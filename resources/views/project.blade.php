@extends('layouts.app', ['title' => $project->title . ' - Key Studio'])
@section('content')
    <livewire:project-show :project-id="$project->id" />
@endsection
