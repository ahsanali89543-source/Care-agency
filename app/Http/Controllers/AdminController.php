<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Contact;
use App\Models\StaffRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'applicationsCount'   => Application::count(),
            'staffRequestsCount'  => StaffRequest::count(),
            'contactsCount'       => Contact::count(),
        ]);
    }

    public function applications()
    {
        $applications = Application::latest()->paginate(5);

        return view('admin.applications', compact('applications'));
    }

    public function downloadCv(Application $application)
    {
        $path = $application->cv_path;

        abort_unless($path && Storage::disk('local')->exists($path), 404);

        $extension = pathinfo($path, PATHINFO_EXTENSION);
        $filename = 'cv-application-' . $application->id . '.' . $extension;

        return Storage::disk('local')->download($path, $filename);
    }

    public function destroyApplication($id): JsonResponse
    {
        $application = Application::findOrFail($id);

        // Remove the uploaded CV file, if there is one
        if ($application->cv_path) {
            Storage::disk('local')->delete($application->cv_path);
        }

        $application->delete();

        return response()->json([
            'success' => true,
            'message' => 'Application deleted successfully.',
        ]);
    }

    public function staffRequests()
    {
        $staffRequests = StaffRequest::latest()->paginate(15);

        return view('admin.staff-requests', compact('staffRequests'));
    }

    public function destroyStaffRequest($id): JsonResponse
    {
        StaffRequest::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Staff request deleted successfully.',
        ]);
    }

    public function contacts()
    {
        $contacts = Contact::latest()->paginate(15);

        return view('admin.contacts', compact('contacts'));
    }

    public function destroyContact($id): JsonResponse
    {
        Contact::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Contact message deleted successfully.',
        ]);
    }
}