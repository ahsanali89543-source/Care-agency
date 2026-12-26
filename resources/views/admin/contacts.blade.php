@extends('layouts.app')

@section('title', 'Contact Messages')

@section('content')
<style>
    #ct-wrap { background:#fff; border-radius:12px; box-shadow:0 1px 3px rgba(0,0,0,.1); overflow:hidden; }
    #ct-scroll { overflow-x:auto; }

    #ct-table {
        width:100% !important;
        min-width:900px !important;
        table-layout:fixed !important;
        border-collapse:collapse !important;
        font-size:14px !important;
        margin:0 !important;
    }
    #ct-table th,
    #ct-table td {
        display:table-cell !important;
        padding:14px 16px !important;
        text-align:left !important;
        vertical-align:middle !important;
        white-space:normal !important;
        overflow-wrap:anywhere;
        box-sizing:border-box !important;
        border:0 !important;
    }
    #ct-table thead th {
        background:#f3f4f6 !important;
        color:#4b5563 !important;
        font-weight:600 !important;
        border-bottom:1px solid #e5e7eb !important;
    }
    #ct-table tbody tr { border-bottom:1px solid #f3f4f6 !important; }
    #ct-table tbody tr:hover { background:#f9fafb; }
    #ct-table td { color:#374151; }
    #ct-table td.ct-name { font-weight:500; color:#111827; }
    #ct-table td.ct-nowrap { white-space:nowrap !important; }
    #ct-table td.ct-empty { text-align:center !important; color:#6b7280; padding:32px 16px !important; }

    #ct-table .ct-btn {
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
    #ct-table .ct-btn-view { background:#0f766e !important; }
    #ct-table .ct-btn-view:hover { background:#115e59 !important; }
    #ct-table .ct-btn-del { background:#dc2626 !important; }
    #ct-table .ct-btn-del:hover { background:#b91c1c !important; }
    #ct-table .ct-btn:disabled { opacity:.6 !important; cursor:not-allowed; }

    #contactDialog { border:0; border-radius:12px; padding:0; width:90%; max-width:520px; box-shadow:0 20px 40px rgba(0,0,0,.25); }
    #contactDialog::backdrop { background:rgba(0,0,0,.5); }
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
                <h1 class="text-3xl font-bold text-gray-900">Contact Messages</h1>
                <p class="mt-2 text-gray-600">View messages submitted by visitors.</p>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="btn">
                Back to Dashboard
            </a>
        </div>

        <div id="ct-wrap">
            <div id="ct-scroll">
                <table id="ct-table">
                    <colgroup>
                        <col style="width:200px">
                        <col style="width:260px">
                        <col style="width:140px">
                        <col style="width:150px">
                        <col style="width:150px">
                    </colgroup>

                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Date</th>
                            <th>Message</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody id="contactsBody">
                        @forelse ($contacts as $contact)
                            <tr>
                                <td class="ct-name">{{ $contact->name }}</td>
                                <td>{{ $contact->email }}</td>
                                <td class="ct-nowrap">{{ $contact->created_at->format('d M Y') }}</td>

                                <td>
                                    @if ($contact->message)
                                        <button type="button"
                                                class="ct-btn ct-btn-view ct-view"
                                                style="background:#0f766e;color:#fff;"
                                                data-name="{{ $contact->name }}"
                                                data-message="{{ $contact->message }}">View</button>
                                    @else
                                        —
                                    @endif
                                </td>

                                <td>
                                    <button type="button"
                                            class="ct-btn ct-btn-del ct-delete"
                                            style="background:#dc2626;color:#fff;"
                                            data-name="{{ $contact->name }}"
                                            data-url="{{ route('admin.contacts.destroy', $contact->id) }}">Delete</button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="ct-empty">No contact messages received yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">
            {{ $contacts->links() }}
        </div>

    </div>
</section>

{{-- Message dialog --}}
<dialog id="contactDialog">
    <div class="dlg-inner">
        <div class="dlg-head">
            <div>
                <h2 class="dlg-title">Contact Message</h2>
                <p id="contactDialogName" class="dlg-name"></p>
            </div>
            <button type="button" id="contactDialogX" class="dlg-x" aria-label="Close">&times;</button>
        </div>

        <div id="contactDialogBody" class="dlg-body"></div>

        <div class="dlg-foot">
            <button type="button" id="contactDialogClose" class="dlg-close">Close</button>
        </div>
    </div>
</dialog>

<script>
    (function () {
        const dialog = document.getElementById('contactDialog');
        const nameEl = document.getElementById('contactDialogName');
        const bodyEl = document.getElementById('contactDialogBody');

        // ---- View message ----
        document.querySelectorAll('.ct-view').forEach(function (btn) {
            btn.addEventListener('click', function () {
                nameEl.textContent = btn.dataset.name;
                bodyEl.textContent = btn.dataset.message;
                dialog.showModal();
            });
        });

        document.getElementById('contactDialogClose').addEventListener('click', () => dialog.close());
        document.getElementById('contactDialogX').addEventListener('click', () => dialog.close());

        dialog.addEventListener('click', function (e) {
            if (e.target === dialog) dialog.close();
        });

        // ---- Delete contact ----
        const csrfToken = '{{ csrf_token() }}';

        document.querySelectorAll('.ct-delete').forEach(function (btn) {
            btn.addEventListener('click', async function () {
                if (!confirm('Delete the message from "' + btn.dataset.name + '"? This cannot be undone.')) {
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
                    if (!document.querySelector('#contactsBody tr')) {
                        window.location.reload();
                    }
                } catch (err) {
                    alert('Could not delete the message. Please try again.');
                    btn.disabled = false;
                    btn.textContent = 'Delete';
                }
            });
        });
    })();
</script>
@endsection