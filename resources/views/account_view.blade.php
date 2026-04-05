@extends('layout')

@section('content')

<h3 class="mb-4">📊 Data Comparison</h3>

<div class="row">

    <!-- DB1 -->
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                DB1 Data
            </div>

            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($db1 as $row)
                        <tr>
                            <td>{{ $row->id ?? '' }}</td>
                            <td>{{ $row->name }}</td>
                            <td>{{ $row->phno }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- DB2 -->
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                DB2 Data
            </div>

            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($db2 as $row)
                        <tr>
                            <td>{{ $row->id ?? '' }}</td>
                            <td>{{ $row->name }}</td>
                            <td>{{ $row->phno }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection