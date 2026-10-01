@if(session()->has('impersonated_by_admin'))
<div id="admin-impersonation-banner" style="background: linear-gradient(90deg, #0f172a 0%, #1e293b 100%); border-bottom: 2px solid #f59e0b; color: #ffffff; padding: 7px 16px; position: sticky; top: 0; z-index: 999999; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; box-shadow: 0 4px 12px rgba(0,0,0,0.18);">
    <div class="container d-flex align-items-center justify-content-between flex-wrap gap-2" style="font-size: 13px; max-width: 1400px; margin: 0 auto;">
        <div class="d-flex align-items-center flex-wrap gap-2">
            <span class="badge" style="background-color: #f59e0b; color: #0f172a; font-weight: 700; font-size: 11px; padding: 3px 8px; border-radius: 4px; letter-spacing: 0.5px; text-transform: uppercase;">
                Admin Impersonation
            </span>
            <span class="text-white ml-2">
                Browsing as <strong>{{ auth()->user()->name ?? auth()->user()->email }}</strong>
                @if(auth()->user()->email)
                    <span style="color: #94a3b8; font-size: 12px;">({{ auth()->user()->email }})</span>
                @endif
                @if(session('impersonator_admin_name'))
                    <span class="d-none d-md-inline" style="color: #cbd5e1; font-size: 12px; margin-left: 6px;">
                        &bull; Admin: <strong>{{ session('impersonator_admin_name') }}</strong>
                    </span>
                @endif
            </span>
        </div>
        <div class="d-flex align-items-center gap-2">
            @if(Route::has('allcustomers'))
                <a href="{{ route('allcustomers') }}" class="btn btn-sm" style="font-size: 12px; padding: 3px 10px; border-radius: 4px; text-decoration: none; border: 1px solid rgba(255,255,255,0.3); color: #e2e8f0; background: rgba(255,255,255,0.06);" target="_blank" title="Open admin customer list in new tab">
                    Customer List
                </a>
            @endif
            <a href="{{ route('admin.customer.exit-impersonation') }}" class="btn btn-sm" style="background-color: #f59e0b; color: #0f172a; font-weight: 600; font-size: 12px; padding: 3px 12px; border-radius: 4px; text-decoration: none; border: none; box-shadow: 0 1px 3px rgba(0,0,0,0.2);">
                Exit & Return to Admin
            </a>
        </div>
    </div>
</div>
@endif
