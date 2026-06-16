@extends('layouts.admin')

@section('title', 'Static pages')

@section('content')
    <div>
        <div class="nk-block-head nk-block-head-sm">
            <div class="nk-block-between">
                <div class="nk-block-head-content">
                    <h3 class="nk-block-title page-title">Static pages</h3>
                    <div class="nk-block-des text-soft">
                        <p>You have total {{$staticPages->total()}} static pages.</p>
                    </div>
                </div><!-- .nk-block-head-content -->
                <div class="nk-block-head-content">
                    <div class="toggle-wrap nk-block-tools-toggle">
                        <a href="#" class="btn btn-icon btn-trigger toggle-expand me-n1" data-target="pageMenu"><em
                                class="icon ni ni-menu-alt-r"></em></a>
                        <div class="toggle-expand-content" data-content="pageMenu">
                            <ul class="nk-block-tools g-3">
                                <li class="nk-block-tools-opt d-none d-sm-block">
                                    <a href="{{route('admin.static-page.create')}}" class="btn btn-primary"><em
                                            class="icon ni ni-plus"></em><span>Add static page</span></a>
                                </li>
                            </ul>
                        </div>
                    </div><!-- .toggle-wrap -->
                </div><!-- .nk-block-head-content -->
            </div><!-- .nk-block-between -->
        </div><!-- .nk-block-head -->
        <div class="nk-block">
            <div class="card card-stretch">
                <div class="card-inner-group">
                    <div class="card-inner p-0">
                        <table class="nk-tb-list nk-tb-ulist">
                            <thead>
                            <tr class="nk-tb-item nk-tb-head">
                                <th class="nk-tb-col"><span class="sub-text">ID</span></th>
                                <th class="nk-tb-col"><span class="sub-text">Title</span></th>
                                <th class="nk-tb-col"><span class="sub-text">Slug</span></th>
                                <th class="nk-tb-col"><span class="sub-text">Last Update</span></th>
                                <th class="nk-tb-col nk-tb-col-tools text-end">

                                </th>
                            </tr><!-- .nk-tb-item -->
                            </thead>
                            <tbody>
                            @foreach($staticPages as $staticPage)
                                <tr class="nk-tb-item">
                                    <td class="nk-tb-col">
                                        {{$staticPage->id}}
                                    </td>
                                    <td class="nk-tb-col">
                                        <a href="{{route('admin.static-page.edit', $staticPage)}}"
                                           class="project-title">
                                            <h6 class="title">{{$staticPage->title}}</h6>
                                        </a>
                                    </td>
                                    <td class="nk-tb-col">
                                        {{ $staticPage->slug }}
                                    </td>
                                    <td class="nk-tb-col">
                                        {{ $staticPage->updated_at?->format('d F Y') }}
                                    </td>
                                    <td class="nk-tb-col nk-tb-col-tools">
                                        <ul class="nk-tb-actions gx-1">
                                            <li>
                                                <div class="drodown">
                                                    <a href="#" class="dropdown-toggle btn btn-sm btn-icon btn-trigger"
                                                       data-bs-toggle="dropdown"><em class="icon ni ni-more-h"></em></a>
                                                    <div class="dropdown-menu dropdown-menu-end">
                                                        <ul class="link-list-opt no-bdr">
                                                            <li>
                                                                <a href="{{route('admin.static-page.edit', $staticPage)}}"><em
                                                                        class="icon ni ni-edit"></em><span>Edit Static page</span></a>
                                                            </li>
                                                            <li><a data-bs-toggle="modal"
                                                                   onclick="$('.form-delete').prop('action', '{{route('admin.static-page.destroy', $staticPage)}}')"
                                                                   href="#modalDelete"><em
                                                                        class="icon ni ni-delete"></em><span>Delete Static page</span></a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </td>
                                </tr><!-- .nk-tb-item -->
                            @endforeach
                            </tbody>
                        </table><!-- .nk-tb-list -->
                    </div>
                    <div class="card-inner">
                        <div class="nk-block-between-md g-3">
                            <div class="g">
                                {{$staticPages->links()}}
                            </div>
                        </div><!-- .nk-block-between -->
                    </div><!-- .card-inner -->
                </div>
            </div><!-- .card -->
        </div><!-- .nk-block -->
        <!-- .Edit Modal-Content -->
        <div class="modal fade" id="modalDelete" wire:ignore.self>
            <div class="modal-dialog" role="document">
                <div class="modal-content"><a href="#" class="close" data-bs-dismiss="modal"><em
                            class="icon ni ni-cross-sm"></em></a>
                    <div class="modal-body modal-body-lg text-center">
                        <div class="nk-modal py-4"><em
                                class="nk-modal-icon icon icon-circle icon-circle-xxl ni ni-cross bg-danger"></em>
                            <form action="#" class="form-delete" method="post">
                                @csrf
                                @method('DELETE')
                                <h4 class="nk-modal-title">Are You Sure ?</h4>
                                <div class="nk-modal-text mt-n2">
                                    <p class="text-soft">This record will be removed permanently.</p>
                                </div>
                                <ul class="d-flex justify-content-center gx-4 mt-4">
                                    <li>
                                        <button type="submit" id="deleteEvent" class="btn btn-success">Yes, Delete it
                                        </button>
                                    </li>
                                    <li>
                                        <button type="button" data-bs-dismiss="modal" data-bs-toggle="modal"
                                                data-bs-target="#editEventPopup" class="btn btn-danger btn-dim">Cancel
                                        </button>
                                    </li>
                                </ul>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- .Delete Modal-content -->
    </div>
@endsection
