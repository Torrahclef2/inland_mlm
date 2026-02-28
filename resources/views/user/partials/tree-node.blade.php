<div class="tree-node" data-level="{{ $level }}">
    <div class="tree-node-wrapper">
        <div class="tree-node-content {{ $node['is_active'] ? 'tree-node-active' : '' }}" 
             title="{{ $node['name'] }} - {{ $node['username'] }}">
            
            <div class="node-header">
                <div class="node-avatar">
                    @if(isset($node['avatar']) && $node['avatar'])
                        <img src="{{ asset('public/'.$node['avatar']) }}" alt="{{ $node['name'] }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    @else
                        {{ strtoupper(substr($node['name'], 0, 1)) }}
                    @endif
                </div>
                <div class="node-info">
                    <div class="node-name">{{ $node['name'] }}</div>
                    <div class="node-username">{{ '@' . $node['username'] }}</div>
                </div>
            </div>
            
            <div class="node-package">{{ $node['package'] }}</div>
            
            @if(isset($node['position']))
            <div>
                <span class="node-position position-{{ $node['position'] }}">
                    <i class="bi bi-arrow-{{ $node['position'] == 'left' ? 'left' : 'right' }}"></i>
                    {{ ucfirst($node['position']) }} Leg
                </span>
            </div>
            @endif
            
            @if(isset($node['left_count']) || isset($node['right_count']))
            <div class="node-stats">
                <div class="node-stat">
                    <div class="node-stat-value">{{ $node['left_count'] ?? 0 }}</div>
                    <div class="node-stat-label">Left</div>
                </div>
                <div class="node-stat">
                    <div class="node-stat-value">{{ $node['right_count'] ?? 0 }}</div>
                    <div class="node-stat-label">Right</div>
                </div>
            </div>
            @endif
        </div>
        
        @if((isset($node['left_child']) || isset($node['right_child'])) && $level < 4)
        <div class="tree-children">
            <div class="tree-child">
                @if(isset($node['left_child']))
                    @include('user.partials.tree-node', ['node' => $node['left_child'], 'level' => $level + 1])
                @else
                    <div class="tree-node" data-level="{{ $level + 1 }}">
                        <div class="tree-node-wrapper">
                            <div class="tree-node-content empty-position">
                                <div class="empty-icon">
                                    <i class="bi bi-plus-circle"></i>
                                </div>
                                <small>Available</small>
                                <div class="mt-2">
                                    <span class="node-position position-left">
                                        <i class="bi bi-arrow-left"></i> Left
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
            <div class="tree-child">
                @if(isset($node['right_child']))
                    @include('user.partials.tree-node', ['node' => $node['right_child'], 'level' => $level + 1])
                @else
                    <div class="tree-node" data-level="{{ $level + 1 }}">
                        <div class="tree-node-wrapper">
                            <div class="tree-node-content empty-position">
                                <div class="empty-icon">
                                    <i class="bi bi-plus-circle"></i>
                                </div>
                                <small>Available</small>
                                <div class="mt-2">
                                    <span class="node-position position-right">
                                        <i class="bi bi-arrow-right"></i> Right
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
