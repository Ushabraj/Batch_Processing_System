@extends('layouts.admin')

@section('content')

<div class="card">
    <h1> Batch Processing System</h1>
</div>

<div class="card">
    <form method="POST"
          action="{{ route('batches.store') }}"
          enctype="multipart/form-data">

        @csrf

        <input type="text"
               name="batch_name"
               placeholder="Batch Name"
               required
               style="padding:10px;width:100%;margin-bottom:10px;">

        <textarea name="description"
                  placeholder="Description"
                  style="padding:10px;width:100%;margin-bottom:10px;"></textarea>

        <input type="file"
               name="file"
               style="margin-bottom:10px;">

        <button style="padding:10px 15px;background:#ff2d20;color:white;border:none;">
            Create Batch
        </button>
    </form>
</div>

<div class="card">
    <h2> Batch List</h2>

    <table style="width:100%; border-collapse:collapse;">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Status</th>
            <th>File</th>
            <th>Action</th>
        </tr>

        @foreach($batches as $batch)
        <tr>
            <td>{{ $batch->id }}</td>
            <td>{{ $batch->batch_name }}</td>
            <td>{{ $batch->status }}</td>

            <td>
                @if($batch->file_path)
                    Uploaded
                @else
                    No File
                @endif
            </td>

            <td>
                <form method="POST"
                      action="{{ route('batches.delete', $batch->id) }}">

                    @csrf
                    @method('DELETE')

                    <button style="background:red;color:white;border:none;padding:5px;">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @endforeach

    </table>
</div>

@endsection
