<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            School Management Dashboard
        </h2>
    </x-slot>

    @php
        $role = auth()->user()->role ?? 'parent';

        $dashboards = [
            'admin' => [
                'title' => 'Administrator Dashboard',
                'description' => 'Manage your entire school system.',
                'items' => [
                    'Student Management',
                    'Teacher Management',
                    'Class Management',
                    'Subject Management',
                    'Examination Management',
                    'School Settings',
                ],
            ],
            'teacher' => [
                'title' => 'Teacher Dashboard',
                'description' => 'Manage your classes and student assessments.',
                'items' => [
                    'My Classes',
                    'My Subjects',
                    'Enter Student Marks',
                    'Manage Assessments',
                    'Student Performance',
                    'Submit Results for Approval',
                ],
            ],
            'parent' => [
                'title' => 'Parent Dashboard',
                'description' => 'Access your child’s academic information.',
                'items' => [
                    'My Children',
                    'Academic Reports',
                    'Examination Results',
                    'Download Report Cards',
                    'Academic Performance',
                ],
            ],
        ];

        $data = $dashboards[$role] ?? $dashboards['parent'];
    @endphp

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white rounded-xl shadow p-8 mb-8">
                <h1 class="text-3xl font-bold text-gray-800">
                    Welcome, {{ auth()->user()->name }}!
                </h1>

                <p class="text-gray-600 mt-2">
                    {{ $data['title'] }}
                </p>

                <p class="text-gray-500 mt-3">
                    {{ $data['description'] }}
                </p>

                <div class="mt-4">
                    <span class="bg-blue-100 text-blue-800 px-4 py-2 rounded-full text-sm font-bold">
                        {{ strtoupper($role) }} ACCOUNT
                    </span>
                </div>
            </div>

            <h2 class="text-xl font-bold text-gray-800 mb-5">
                Dashboard Services
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @php
$links = [
  'My Children' => '/parent/children',
  'Academic Reports' => '/reports',
  'Examination Results' => '/results',
  'Download Report Cards' => '/report-cards',
  'Academic Performance' => '/performance',
  'Student Management' => '/students',
  'Teacher Management' => '/teachers',
  'Parent Management' => '/parents',
  'Class Management' => '/classes',
  'Subject Management' => '/subjects',
  'Examination Management' => '/exams',
  'Report Management' => '/reports',
  'System Settings' => '/settings',
];
@endphp
@foreach($data['items'] as $item)
                    <a href="{{ $item['url'] ?? '/reports' }}" class="bg-white rounded-xl shadow p-6 border-l-4 border-blue-600">
                        <h3 class="text-lg font-semibold text-gray-800">
                            {{ $item }}
                        </h3>

                        <p class="text-sm text-gray-500 mt-2">
                            Access and manage {{ strtolower($item) }}.
                        </p>

                        <span class="inline-block mt-4 text-blue-600 font-semibold text-sm">
                            View &rarr;
                        </span>
                    </a>
                @endforeach
            </div>

        </div>
    </div>
</x-app-layout>