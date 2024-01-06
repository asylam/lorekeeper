{!! Form::open(['url' => 'admin/dialogue/edit-link/'.$link->id]) !!}

    <h3>Symbolic Link</h3>
    <p>
        This is a symbolic link between the dialogue above and its child. In the dialogue itself, this will go on to the child as if it were a true child - without the added dialogues!
        This way you can make more circular dialogues or ones with multiple options more easily.
    </p>
    <p>
        If you instead want this to be a regular child, you must delete the link and create a regular child.
    </p>

    <div class="form-group d-flex">
        {!! Form::label('child_id', 'Child:', ['class' => 'col-md-2']) !!}
        {!! Form::select('child_id', $children, $link->child_id, ['class' => 'form-control col-md-10']) !!}
    </div>

    <div class="text-right">
        {!! Form::submit('Edit Link', ['class' => 'btn btn-primary']) !!}
    </div>

{!! Form::close() !!}
