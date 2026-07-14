@extends('layouts.app')

@section('content')
<script>
    window.location.href = "{{ route('courses.index') }}";
</script>
@endsection
