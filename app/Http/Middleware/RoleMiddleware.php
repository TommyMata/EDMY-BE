<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $rolesAndAgencies): Response
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => 'Unauthorized: No User'], 403);
        }

        // Split roles and agencies using "|" separator first
        $roleAgencyPairs = explode('|', $rolesAndAgencies);

        foreach ($roleAgencyPairs as $pair) {
            $parts = explode(',', $pair);
            $requiredRole = trim($parts[0]); // Role is always required
            $requiredAgency = isset($parts[1]) ? trim($parts[1]) : null; // Agency is optional

            // Check if the user has at least one required role
            if ($user->roles()->where('name', $requiredRole)->exists()) {
                // If an agency check is required, verify it, otherwise allow access
                if (!$requiredAgency || ($user->link_agency && $user->link_agency->name === $requiredAgency)) {
                    return $next($request); // Grant access
                }
            }
        }

        return response()->json(['message' => 'Unauthorized: Role or Agency Mismatch'], 403);
    }
}