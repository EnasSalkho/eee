<!-- {{-- This file is used for menu items by any Backpack v7 theme --}}
<li class="nav-item"><a class="nav-link" href="{{ backpack_url('dashboard') }}"><i class="la la-home nav-icon"></i>
        {{ trans('backpack::base.dashboard') }}</a></li> -->

{{-- Dashboard --}}
<x-backpack::menu-item title="Dashboard" icon="la la-home" :link="backpack_url('dashboard')" />
<!-- <li class="nav-item">
    <a class="nav-link" href="{{ backpack_url('dashboard') }}">
        <i class="la la-home nav-icon"></i>
        Dashboard
    </a>
</li> -->

{{-- Course Module --}}
<x-backpack::menu-item title="Courses" icon="la la-book" :link="backpack_url('course')" />

<x-backpack::menu-item title="Forums" icon="la la-question" :link="backpack_url('forum')" />
<x-backpack::menu-item title="Forum posts" icon="la la-question" :link="backpack_url('forum-post')" />
<x-backpack::menu-item title="Forum comments" icon="la la-question" :link="backpack_url('forum-comment')" />