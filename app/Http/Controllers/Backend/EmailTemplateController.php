<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\EmailTemplate;
use App\Services\EmailTemplateService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use App\Notifications\TestEmailTemplateNotification;

class EmailTemplateController extends Controller
{
    /**
     * Authorize admin user
     */
    protected function authorizeAdmin(string $permission = 'admin.email-templates.index'): Admin
    {
        $user = auth()->guard('admin')->user();
        if (! ($user instanceof Admin) || (! $user->can($permission) && ! $user->hasRole('superadmin'))) {
            abort(403, 'Unauthorized access to email templates.');
        }
        return $user;
    }

    /**
     * Display a listing of email templates.
     */
    public function index(Request $request)
    {
        $this->authorizeAdmin('admin.email-templates.index');

        if ($request->ajax()) {
            $totalRecords = EmailTemplate::count();

            $query = EmailTemplate::query()->with('updater');

            if ($request->filled('category') && $request->category !== 'all') {
                $query->where('category', $request->category);
            }

            if ($request->filled('status')) {
                if ($request->status === 'active') {
                    $query->where('is_active', true);
                } elseif ($request->status === 'inactive') {
                    $query->where('is_active', false);
                }
            }

            $searchValue = $request->input('search.value') ?: $request->input('search_custom');
            if (!empty($searchValue)) {
                $query->where(function ($q) use ($searchValue) {
                    $q->where('name', 'like', "%{$searchValue}%")
                      ->orWhere('code', 'like', "%{$searchValue}%")
                      ->orWhere('subject', 'like', "%{$searchValue}%")
                      ->orWhere('description', 'like', "%{$searchValue}%");
                });
            }

            $filteredRecords = $query->count();

            $columns = [
                0 => 'name',
                1 => 'subject',
                2 => 'category',
                3 => 'is_active',
            ];
            $orderColumnIndex = $request->input('order.0.column');
            $orderDirection = $request->input('order.0.dir', 'asc');
            if (isset($columns[$orderColumnIndex])) {
                $query->orderBy($columns[$orderColumnIndex], $orderDirection);
            } else {
                $query->orderBy('category')->orderBy('name');
            }

            $start = (int) ($request->input('start', 0));
            $length = (int) ($request->input('length', 20));
            if ($length > 0) {
                $query->offset($start)->limit($length);
            }

            $templates = $query->get();

            $data = [];
            foreach ($templates as $template) {
                $customizedBadge = '';
                if (!empty($template->default_content) && $template->content !== $template->default_content) {
                    $customizedBadge = '<span class="badge badge-soft-info text-primary font-size-10 ms-1" title="Custom text modified by admin"><i class="icon-mdi-pencil me-1"></i>Customized</span>';
                }
                $description = $template->description ? '<p class="text-muted font-size-12 mb-0 mt-1 line-clamp-1" title="'.e($template->description).'">'.e(\Illuminate\Support\Str::limit($template->description, 75)).'</p>' : '';
                $nameHtml = '<div class="d-flex flex-column">' .
                    '<a href="'.route('admin.email-templates.edit', $template->id).'" class="fw-bold text-dark text-decoration-none font-size-14">' .
                        e($template->name) .
                    '</a>' .
                    '<div class="d-flex align-items-center gap-2 mt-1">' .
                        '<code class="font-size-11 text-muted" style="background: #f1f5f9; padding: 1px 5px; border-radius: 3px;">' . e($template->code) . '</code>' .
                        $customizedBadge .
                    '</div>' .
                    $description .
                '</div>';

                $subjectHtml = '<div class="font-size-13 fw-medium text-dark">' . e($template->subject) . '</div>';

                $categoryHtml = '<span class="badge '.$template->category_badge_class.' font-size-12 px-2 py-1">' . e($template->category_name) . '</span>';

                $statusHtml = '<div class="form-check form-switch d-inline-block">' .
                    '<input class="form-check-input status-toggle" type="checkbox" role="switch" data-id="'.$template->id.'" '.($template->is_active ? 'checked' : '').' title="Toggle active status">' .
                '</div>';

                $actionButtons = '<div class="btn-group btn-group-sm">' .
                    '<button type="button" class="btn btn-outline-secondary btn-preview" data-id="'.$template->id.'" data-name="'.e($template->name).'" title="Quick Preview"><i class="icon-mdi-eye-outline"></i></button>' .
                    '<button type="button" class="btn btn-outline-secondary btn-send-test" data-id="'.$template->id.'" data-name="'.e($template->name).'" title="Send Test Email"><i class="icon-mdi-send"></i></button>' .
                    '<a href="'.route('admin.email-templates.edit', $template->id).'" class="btn btn-primary px-2" title="Edit Template"><i class="icon-mdi-pencil-outline me-1"></i> Edit</a>' .
                '</div>';

                $data[] = [
                    'name' => $nameHtml,
                    'subject' => $subjectHtml,
                    'category' => $categoryHtml,
                    'status' => $statusHtml,
                    'actions' => $actionButtons,
                ];
            }

            return response()->json([
                'draw' => intval($request->draw),
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $filteredRecords,
                'data' => $data,
            ]);
        }

        $category = $request->get('category', 'all');
        $status = $request->get('status', 'all');
        $search = $request->get('search');

        $query = EmailTemplate::query()->with('updater')->orderBy('category')->orderBy('name');

        if (!empty($category) && $category !== 'all') {
            $query->where('category', $category);
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $templates = $query->paginate(20)->withQueryString();

        // Calculate summary counters
        $stats = [
            'total'      => EmailTemplate::count(),
            'active'     => EmailTemplate::where('is_active', true)->count(),
            'inactive'   => EmailTemplate::where('is_active', false)->count(),
            'customized' => EmailTemplate::whereNotNull('default_content')
                                ->whereRaw('content != default_content')
                                ->count(),
        ];

        // Category counts
        $categories = EmailTemplate::CATEGORIES;
        $rawCounts = EmailTemplate::selectRaw('category, count(*) as count')
            ->groupBy('category')
            ->pluck('count', 'category')
            ->toArray();
        $categoryCounts = [];
        foreach ($categories as $key => $label) {
            $categoryCounts[$key] = $rawCounts[$key] ?? 0;
        }

        return view('backend.email_templates.index', compact(
            'templates',
            'stats',
            'categories',
            'categoryCounts',
            'category',
            'status',
            'search'
        ));
    }

    /**
     * Show the form for editing the specified email template.
     */
    public function edit($id)
    {
        $this->authorizeAdmin('admin.email-templates.edit');

        $template = EmailTemplate::with('updater')->findOrFail($id);
        $sampleData = EmailTemplateService::getSampleData($template);
        $initialPreview = EmailTemplateService::renderPreview($template);

        return view('backend.email_templates.edit', compact(
            'template',
            'sampleData',
            'initialPreview'
        ));
    }

    /**
     * Update the specified email template in storage.
     */
    public function update(Request $request, $id)
    {
        $this->authorizeAdmin('admin.email-templates.edit');

        $template = EmailTemplate::findOrFail($id);

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'subject'     => 'required|string|max:255',
            'content'     => 'required|string',
            'is_active'   => 'nullable|boolean',
            'category'    => 'nullable|string|max:100',
            'description' => 'nullable|string|max:1000',
        ]);

        $template->name = $validated['name'];
        $template->subject = $validated['subject'];
        $template->content = $validated['content'];
        $template->is_active = $request->boolean('is_active');
        if (!empty($validated['category'])) {
            $template->category = $validated['category'];
        }
        if (isset($validated['description'])) {
            $template->description = $validated['description'];
        }
        $template->last_updated_by = auth()->guard('admin')->id();
        $template->save();

        $notification = [
            'message'    => "Email template '{$template->name}' updated successfully.",
            'alert-type' => 'success',
        ];

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Template updated successfully.",
                'template' => $template,
            ]);
        }

        return redirect()->route('admin.email-templates.index')->with($notification);
    }

    /**
     * Live Ajax Preview of subject and content with replaced variables.
     */
    public function preview(Request $request, $id): JsonResponse
    {
        $this->authorizeAdmin('admin.email-templates.index');

        $template = EmailTemplate::findOrFail($id);

        $overrideSubject = $request->input('subject');
        $overrideContent = $request->input('content');

        $preview = EmailTemplateService::renderPreview(
            $template,
            [],
            $overrideSubject,
            $overrideContent
        );

        return response()->json([
            'success' => true,
            'subject' => $preview['subject'],
            'html'    => $preview['html'],
        ]);
    }

    /**
     * Reset a template to its factory default content & subject.
     */
    public function reset(Request $request, $id)
    {
        $this->authorizeAdmin('admin.email-templates.edit');

        $template = EmailTemplate::findOrFail($id);
        EmailTemplateService::resetToDefault($template);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Template reset to original defaults.",
                'subject' => $template->subject,
                'content' => $template->content,
            ]);
        }

        $notification = [
            'message'    => "Template '{$template->name}' has been restored to default.",
            'alert-type' => 'info',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Send a real test email with current or saved template content.
     */
    public function sendTest(Request $request, $id): JsonResponse
    {
        $this->authorizeAdmin('admin.email-templates.edit');

        $template = EmailTemplate::findOrFail($id);

        $request->validate([
            'test_email' => 'required|email',
        ]);

        $recipient = $request->input('test_email');
        $overrideSubject = $request->input('subject');
        $overrideContent = $request->input('content');

        try {
            $preview = EmailTemplateService::renderPreview(
                $template,
                [],
                $overrideSubject,
                $overrideContent
            );

            $subject = "[TEST] " . $preview['subject'];
            $html = $preview['html'];

            Notification::route('mail', $recipient)->notify(new TestEmailTemplateNotification($subject, $html));

            return response()->json([
                'success' => true,
                'message' => "Test email successfully sent to {$recipient}!",
            ]);
        } catch (\Throwable $e) {
            Log::error("Failed to send test email: " . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => "Could not send test email: " . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Quick toggle active status via Ajax.
     */
    public function toggleStatus(Request $request, $id): JsonResponse
    {
        $this->authorizeAdmin('admin.email-templates.edit');

        $template = EmailTemplate::findOrFail($id);
        $template->is_active = ! $template->is_active;
        $template->last_updated_by = auth()->guard('admin')->id();
        $template->save();

        return response()->json([
            'success'   => true,
            'is_active' => $template->is_active,
            'message'   => $template->is_active ? 'Template activated.' : 'Template deactivated.',
        ]);
    }
}
