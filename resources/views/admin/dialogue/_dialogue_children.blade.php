<li class="mx-auto" {{ isset($link) ? 'style=opacity:0.5' : '' }}>
    @if (isset($link))
        <div class="text-center"><i class="fas fa-link"></i></div>
        <a class="btn btn-primary btn-sm mb-1" onClick="editLink({{ $link->id }})">
            <i class="fas fa-pencil-alt"></i>
        </a>
        <a class="btn btn-danger btn-sm mb-1" onClick="deleteLink({{ $link->id }})">
            <i class="fas fa-trash"></i>
        </a>
    @else
        <a class="btn btn-primary btn-sm mb-1" onClick="createChild({{ $children->id }})">
            <i class="fas fa-plus"></i>
        </a>
        <a class="btn btn-primary btn-sm mb-1" onClick="editChild({{ $children->id }})">
            <i class="fas fa-pencil-alt"></i>
        </a>
        <a class="btn btn-danger btn-sm mb-1" onClick="deleteChild({{ $children->id }})">
            <i class="fas fa-trash"></i>
        </a>
    @endisset
    <div class="member-view-box" id="children-{{ $children->id }}">
        <div class="member-image">
            @if ($children->dialogueImage)
                <div>
                    <img src="{{ $children->dialogueImage->imageUrl }}" class="dialogue-img" style="max-width:200px;" />
                </div>
            @else
                <div>
                    <h4>Narrator</h4>
                </div>
            @endif
            <div class="member-details text-center">
                <strong>{!! $children->displayname !!}</strong>
                <p class="mb-0" style="overflow-wrap: break-word;">
                    {{ Illuminate\Support\Str::limit($children->dialogue, 20, $end = '...') }}
                    <br>
                </p>
            </div>
        </div>
    </div>

    @if (!isset($link))
        @if ($children->children->count() || $children->links->count())
            <a href="javascript:void(0);">
                <i class="fas fa-sort-down" style="margin-left:1px"></i>
            </a>
            <ul class="active">
                @if ($children->children->count())
                    @foreach ($children->children as $child)
                        @include('admin.dialogue._dialogue_children', ['children' => $child])
                    @endforeach
                @endif
                @if ($children->links->count())
                    @foreach ($children->links as $link)
                        @include('admin.dialogue._dialogue_children', ['children' => $link->child, 'link' => $link])
                    @endforeach
                @endif
            </ul>
        @endif
        {{-- @if ($children->links->count())
    <a href="javascript:void(0);">
        <i class="fas fa-link" style="margin-left:1px"></i>
    </a>
        <ul class="active" style="opacity:0.5;">
            @foreach ($children->links as $link)
                @include('admin.dialogue._dialogue_children', ['children' => $link->child, 'link' => $link])
            @endforeach
        </ul>
    @endif --}}
    @endif

    <script>
        function createChild(id) {
            loadModal("{{ url('admin/dialogue/create/child') }}/" + id, 'Create Child');
        }

        function editChild(id) {
            loadModal("{{ url('admin/dialogue/edit/child') }}/" + id, 'Edit Child');
        }

        function deleteChild(id) {
            loadModal("{{ url('admin/dialogue/delete') }}/" + id, 'Delete Child');
        }

        function editLink(id) {
            loadModal("{{ url('admin/dialogue/edit-link') }}/" + id, 'Edit Link');
        }

        function deleteLink(id) {
            loadModal("{{ url('admin/dialogue/delete-link') }}/" + id, 'Delete Link');
        }
    </script>
</li>
