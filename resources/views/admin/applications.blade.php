@extends('layouts.app')

@section('title', 'Job Applications')

@section('content')
<style>
    #aj-wrap { background:#fff; border-radius:12px; box-shadow:0 1px 3px rgba(0,0,0,.1); overflow:hidden; }
    #aj-scroll { overflow-x:auto; }

    #aj-table {
        width:100% !important;
        min-width:1210px !important;
        table-layout:fixed !important;
        border-collapse:collapse !important;
        font-size:14px !important;
        margin:0 !important;
    }
    #aj-table th,
    #aj-table td {
        display:table-cell !important;
        padding:14px 16px !important;
        text-align:left !important;
        vertical-align:middle !important;
        white-space:normal !important;
        overflow-wrap:anywhere;
        box-sizing:border-box !important;
        border:0 !important;
    }
    #aj-table thead th {
        background:#f3f4f6 !important;
        color:#4b5563 !important;
        font-weight:600 !important;
        border-bottom:1px solid #e5e7eb !important;
    }
    #aj-table tbody tr { border-bottom:1px solid #f3f4f6 !important; }
    #aj-table tbody tr:hover { background:#f9fafb; }
    #aj-table td { color:#374151; }
    #aj-table td.aj-name { font-weight:500; color:#111827; }
    #aj-table td.aj-nowrap { white-space:nowrap !important; }
    #aj-table td.aj-empty { text-align:center !important; color:#6b7280; padding:32px 16px !important; }

    #aj-table .aj-cv { color:#0f766e; font-weight:500; text-decoration:none; }
    #aj-table .aj-cv:hover { text-decoration:underline; }

    #aj-table .aj-btn {
        display:inline-block !important;
        width:auto !important;
        min-width:70px !important;
        height:auto !important;
        padding:7px 14px !important;
        border:0 !important;
        border-radius:6px !important;
        cursor:pointer;
        font-size:12px !important;
        font-weight:600 !important;
        line-height:1.4 !important;
        text-align:center !important;
        text-indent:0 !important;
        text-transform:none !important;
        letter-spacing:normal !important;
        color:#fff !important;
        -webkit-text-fill-color:#fff !important;
        opacity:1 !important;
        visibility:visible !important;
    }
    #aj-table .aj-btn-view { background:#0f766e !important; }
    #aj-table .aj-btn-view:hover { background:#115e59 !important; }
    #aj-table .aj-btn-del { background:#dc2626 !important; }
    #aj-table .aj-btn-del:hover { background:#b91c1c !important; }
    #aj-table .aj-btn:disabled { opacity:.6 !important; cursor:not-allowed; }

    #messageDialog { border:0; border-radius:12px; padding:0; width:90%; max-width:520px; box-shadow:0 20px 40px rgba(0,0,0,.25); }
    #messageDialog::backdrop { background:rgba(0,0,0,.5); }
    .dlg-inner { padding:24px; }
    .dlg-head { display:flex; justify-content:space-between; align-items:flex-start; gap:16px; }
    .dlg-title { margin:0; font-size:18px; font-weight:700; color:#111827; }
    .dlg-name { margin:4px 0 0; font-size:14px; color:#6b7280; }
    .dlg-x { background:none; border:0; font-size:26px; line-height:1; color:#9ca3af; cursor:pointer; }
    .dlg-x:hover { color:#374151; }
    .dlg-body { margin-top:16px; max-height:320px; overflow-y:auto; white-space:pre-line; word-wrap:break-word;
                background:#f9fafb; border-radius:8px; padding:16px; font-size:14px; color:#374151; }
    .dlg-foot { margin-top:20px; text-align:right; }
    .dlg-close { background:#e5e7eb; color:#1f2937; border:0; cursor:pointer; padding:8px 16px; border-radius:6px; font-size:14px; font-weight:600; }
    .dlg-close:hover { background:#d1d5db; }
</style>

<section class="min-h-screen bg-gray-50 px-4 py-12 sm:px-6">
    <div class="mx-auto max-w-7xl">

        <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Job Applications</h1>
                <p class="mt-2 text-gray-600">View submitted job applications.</p>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="btn">
                Back to Dashboard
            </a>
        </div>

        <div id="aj-wrap">
            <div id="aj-scroll">
                <table id="aj-table">
                    <colgroup>
                        <col style="width:160px">
                        <col style="width:240px">
                        <col style="width:140px">
                        <col style="width:140px">
                        <col style="width:100px">
                        <col style="width:100px">
                        <col style="width:120px">
                        <col style="width:100px">
                        <col style="width:110px">
                    </colgroup>

                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th>Postcode</th>
                            <th>CV</th>
                            <th>Date</th>
                            <th>Message</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody id="applicationsBody">
                        @forelse ($applications as $application)
                            <tr>
                                <td class="aj-name">{{ $application->name }}</td>
                                <td>{{ $application->email }}</td>
                                <td>{{ $application->phone }}</td>
                                <td>{{ $application->role }}</td>
                                <td>{{ $application->postcode ?: '—' }}</td>

                                <td>
                                    @if ($application->cv_path)
                                        <a href="{{ route('admin.applications.cv', $application) }}" class="aj-cv">
                                            Download CV
                                        </a>
                                    @else
                                        —
                                    @endif
                                </td>

                                <td class="aj-nowrap">{{ $application->created_at->format('d M Y') }}</td>

                                <td>
                                    @if ($application->message)
                                        <button type="button"
                                                class="aj-btn aj-btn-view aj-view"
                                                style="background:#0f766e;color:#fff;"
                                                data-name="{{ $application->name }}"
                                                data-message="{{ $application->message }}">View</button>
                                    @else
                                        —
                                    @endif
                                </td>

                                <td>
                                    <button type="button"
                                            class="aj-btn aj-btn-del aj-delete"
                                            style="background:#dc2626;color:#fff;"
                                            data-name="{{ $application->name }}"
                                            data-url="{{ route('admin.applications.destroy', $application->id) }}">Delete</button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="aj-empty">No applications received yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">
            {{ $applications->links() }}
        </div>

    </div>
</section>

{{-- Message dialog --}}
<dialog id="messageDialog">
    <div class="dlg-inner">
        <div class="dlg-head">
            <div>
                <h2 class="dlg-title">Applicant Message</h2>
                <p id="messageDialogName" class="dlg-name"></p>
            </div>
            <button type="button" id="messageDialogX" class="dlg-x" aria-label="Close">&times;</button>
        </div>

        <div id="messageDialogBody" class="dlg-body"></div>

        <div class="dlg-foot">
            <button type="button" id="messageDialogClose" class="dlg-close">Close</button>
        </div>
    </div>
</dialog>

<script>
    (function () {
        const dialog = document.getElementById('messageDialog');
        const nameEl = document.getElementById('messageDialogName');
        const bodyEl = document.getElementById('messageDialogBody');

        // ---- View message ----
        document.querySelectorAll('.aj-view').forEach(function (btn) {
            btn.addEventListener('click', function () {
                nameEl.textContent = btn.dataset.name;
                bodyEl.textContent = btn.dataset.message;
                dialog.showModal();
            });
        });

        document.getElementById('messageDialogClose').addEventListener('click', () => dialog.close());
        document.getElementById('messageDialogX').addEventListener('click', () => dialog.close());

        dialog.addEventListener('click', function (e) {
            if (e.target === dialog) dialog.close();
        });

        // ---- Delete application ----
        const csrfToken = '{{ csrf_token() }}';

        document.querySelectorAll('.aj-delete').forEach(function (btn) {
            btn.addEventListener('click', async function () {
                if (!confirm('Delete the application from "' + btn.dataset.name + '"? This cannot be undone.')) {
                    return;
                }

                btn.disabled = true;
                btn.textContent = 'Deleting...';

                try {
                    const response = await fetch(btn.dataset.url, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    if (!response.ok) throw new Error('Request failed');

                    btn.closest('tr').remove();
                    if (!document.querySelector('#applicationsBody tr')) {
                        window.location.reload();
                    }
                } catch (err) {
                    alert('Could not delete the application. Please try again.');
                    btn.disabled = false;
                    btn.textContent = 'Delete';
                }
            });
        });
    })();
</script>
@endsection