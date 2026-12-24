<x-app-layout>
<x-slot name="header"><h2>My Children</h2></x-slot>
<div class='py-6 max-w-4xl mx-auto px-4'>
@forelse($children as $c)
<div>{{ $c->first_name ?? '' }} {{ $c->last_name ?? '' }} - {{ $c->admission_number ?? '' }}</div>
@empty<p>No children linked to your account yet. Ask Admin to link your child to you.</p>@endforelse
</div>
</x-app-layout>
