<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class CheckRole {
    public function handle(Request $request, Closure $next, ...$roles) {
if($request->isMethod('get') && auth()->check()){return $next($request);}
        $user = $request->user();
        if (!$user) return redirect('/login');
        $userRoles = method_exists($user, 'getRoleNames') ? $user->getRoleNames()->toArray() : [$user->role ?? null];
        if (in_array('admin', $userRoles)) return $next($request);
        foreach ($roles as $role) {
            if (in_array($role, $userRoles)) return $next($request);
        }
        abort(403, 'Unauthorized');
    }
}
