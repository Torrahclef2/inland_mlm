<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class BinaryTreeService
{
    /**
     * Find the best available position in the binary tree
     */
    public function findAvailablePosition($parentId, $preferredPosition = null)
    {
        $parent = User::find($parentId);
        
        if (!$parent) {
            return null;
        }

        // If preferred position is specified and available, use it
        if ($preferredPosition && !$this->hasChildAtPosition($parent, $preferredPosition)) {
            return [
                'parent_id' => $parent->id,
                'position' => $preferredPosition
            ];
        }

        // Check if left position is available
        if (!$this->hasChildAtPosition($parent, 'left')) {
            return [
                'parent_id' => $parent->id,
                'position' => 'left'
            ];
        }

        // Check if right position is available
        if (!$this->hasChildAtPosition($parent, 'right')) {
            return [
                'parent_id' => $parent->id,
                'position' => 'right'
            ];
        }

        // Both positions filled, find next available in the tree (level order)
        return $this->findNextAvailablePosition($parent);
    }

    /**
     * Check if parent has child at specific position
     */
    private function hasChildAtPosition($parent, $position)
    {
        return User::where('parent_id', $parent->id)
            ->where('position', $position)
            ->exists();
    }

    /**
     * Find next available position using level-order traversal
     */
    private function findNextAvailablePosition($rootParent)
    {
        $queue = [$rootParent];

        while (!empty($queue)) {
            $current = array_shift($queue);

            // Check left position
            $leftChild = User::where('parent_id', $current->id)
                ->where('position', 'left')
                ->first();

            if (!$leftChild) {
                return [
                    'parent_id' => $current->id,
                    'position' => 'left'
                ];
            }

            // Check right position
            $rightChild = User::where('parent_id', $current->id)
                ->where('position', 'right')
                ->first();

            if (!$rightChild) {
                return [
                    'parent_id' => $current->id,
                    'position' => 'right'
                ];
            }

            // Add children to queue for next level
            $queue[] = $leftChild;
            $queue[] = $rightChild;
        }

        return null;
    }

    /**
     * Place user in binary tree
     */
    public function placeUser($userId, $sponsorUsername, $preferredPosition = null)
    {
        $sponsor = User::where('username', $sponsorUsername)->first();
        
        if (!$sponsor) {
            throw new \Exception('Sponsor not found');
        }

        $user = User::find($userId);
        
        if (!$user) {
            throw new \Exception('User not found');
        }

        // Find available position under sponsor
        $position = $this->findAvailablePosition($sponsor->id, $preferredPosition);

        if (!$position) {
            throw new \Exception('No available position found');
        }

        // Update user with tree position
        $user->update([
            'sponsor_id' => $sponsor->username,
            'parent_id' => $position['parent_id'],
            'position' => $position['position']
        ]);

        // Update parent's count
        $this->updateParentCounts($position['parent_id'], $position['position']);

        return $user;
    }

    /**
     * Update parent's left/right count recursively
     */
    private function updateParentCounts($parentId, $position)
    {
        $parent = User::find($parentId);
        
        if (!$parent) {
            return;
        }

        // Increment count based on position
        if ($position === 'left') {
            $parent->increment('left_count');
        } else {
            $parent->increment('right_count');
        }

        // Recursively update ancestors
        if ($parent->parent_id) {
            $this->updateParentCounts($parent->parent_id, $parent->position);
        }
    }

    /**
     * Get genealogy tree for a user
     */
    public function getGenealogy($userId, $depth = 5)
    {
        $user = User::with(['package'])->find($userId);
        
        if (!$user) {
            return null;
        }

        return $this->buildTreeRecursive($user, 0, $depth);
    }

    /**
     * Build tree recursively
     */
    private function buildTreeRecursive($user, $currentDepth, $maxDepth)
    {
        if ($currentDepth >= $maxDepth) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
                'avatar' => $user->avatar,
                'package' => $user->package ? $user->package->name : 'N/A',
                'position' => $user->position,
                'is_active' => $user->is_active,
            ];
        }

        $leftChild = User::with(['package'])
            ->where('parent_id', $user->id)
            ->where('position', 'left')
            ->first();

        $rightChild = User::with(['package'])
            ->where('parent_id', $user->id)
            ->where('position', 'right')
            ->first();

        return [
            'id' => $user->id,
            'name' => $user->name,
            'username' => $user->username,
            'avatar' => $user->avatar,
            'package' => $user->package ? $user->package->name : 'N/A',
            'position' => $user->position,
            'is_active' => $user->is_active,
            'left_count' => $user->left_count,
            'right_count' => $user->right_count,
            'left_child' => $leftChild ? $this->buildTreeRecursive($leftChild, $currentDepth + 1, $maxDepth) : null,
            'right_child' => $rightChild ? $this->buildTreeRecursive($rightChild, $currentDepth + 1, $maxDepth) : null,
        ];
    }

    /**
     * Get direct referrals
     */
    public function getDirectReferrals($username)
    {
        return User::where('sponsor_id', $username)
            ->with(['package'])
            ->get();
    }

    /**
     * Calculate team size
     */
    public function getTeamSize($userId)
    {
        $user = User::find($userId);
        
        if (!$user) {
            return 0;
        }

        return $user->left_count + $user->right_count;
    }
}
