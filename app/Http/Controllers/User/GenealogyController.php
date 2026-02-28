<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\BinaryTreeService;
use Illuminate\Http\Request;

class GenealogyController extends Controller
{
    protected $binaryTreeService;

    public function __construct(BinaryTreeService $binaryTreeService)
    {
        $this->binaryTreeService = $binaryTreeService;
    }

    public function index()
    {
        $user = auth()->user();
        $tree = $this->binaryTreeService->getGenealogy($user->id, 5);
        $referrals = $this->binaryTreeService->getDirectReferrals($user->username);

        return view('user.genealogy', compact('tree', 'referrals'));
    }
}
