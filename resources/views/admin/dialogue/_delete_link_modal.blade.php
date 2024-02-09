@if ($link)
    {!! Form::open(['url' => 'admin/dialogue/delete-link/' . $link->id]) !!}

    <p>You are about to delete the link between from {{ $link->parent->id }} and {{ $link->child->id }}. This is not reversible.</p>
    <p>Are you sure you want to delete this link?</p>

    <div class="text-right">
        {!! Form::submit('Delete Link', ['class' => 'btn btn-danger']) !!}
    </div>

    {!! Form::close() !!}
@else
    Invalid link selected.
@endif
