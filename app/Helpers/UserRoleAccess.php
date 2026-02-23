<?php

namespace App\Helpers;

use App\Http\Middleware\UserHasRole;
use App\Models\Role;


class UserRoleAccess
{
    // Agencies
    public const API_SEARCH_AGENCIES = [Role::ADMIN, Role::WS_SCHOOL_ADMIN, Role::WS_GLOBAL_SALES_MANAGER,
        Role::WS_REGIONAL_MANAGER, Role::WS_COUNTRY_MANAGER, Role::WS_AGENT_REPRESENTATIVE,
        Role::AGENT];

    public const API_APPLICATIONS = [Role::ADMIN, Role::WS_SCHOOL_ADMIN, Role::WS_GLOBAL_SALES_MANAGER,
        Role::WS_REGIONAL_MANAGER, Role::WS_COUNTRY_MANAGER, Role::WS_AGENT_REPRESENTATIVE,
        Role::AGENT, Role::STUDENT, Role::WS_ASSISTANT, Role::SCHOOL_ACCOUNT];

    public const API_APPLICATIONS_AGENT_REP = [Role::ADMIN, Role::WS_SCHOOL_ADMIN, Role::WS_GLOBAL_SALES_MANAGER,
        Role::WS_REGIONAL_MANAGER, Role::WS_COUNTRY_MANAGER];

    public const API_TOP_SCHOOLS = [Role::ADMIN, Role::WS_SCHOOL_ADMIN];

    public const API_SCHOOL_ACCOUNT= [Role::ADMIN, Role::WS_SCHOOL_ADMIN, Role::SCHOOL_ACCOUNT];

    public const API_SCHOOL_TERMS= [Role::ADMIN, Role::WS_SCHOOL_ADMIN];

    public const API_SEARCH_DASHBOARD = [Role::ADMIN, Role::WS_SCHOOL_ADMIN, Role::WS_GLOBAL_SALES_MANAGER,
        Role::WS_REGIONAL_MANAGER, Role::WS_COUNTRY_MANAGER, Role::WS_AGENT_REPRESENTATIVE,
        Role::AGENT, Role::SCHOOL_ACCOUNT];

    public const API_SCHOOL_PROGRAMS= [Role::ADMIN, Role::WS_SCHOOL_ADMIN];

    public const API_ENROLLMENT = [
        Role::ADMIN,
        Role::WS_SCHOOL_ADMIN,
        Role::WS_GLOBAL_SALES_MANAGER,
        Role::WS_REGIONAL_MANAGER,
        Role::WS_COUNTRY_MANAGER,
        Role::WS_ACCOUNTING,
        Role::AGENT,
        Role::SCHOOL_ACCOUNT,
        Role::WS_ASSISTANT
    ];

    public const API_EXPECTED_APPLICATION = [
        Role::ADMIN,
        Role::WS_SCHOOL_ADMIN
    ];

    public const API_PROGRAMS = [Role::ADMIN, Role::WS_SCHOOL_ADMIN];

    public const API_STUDENT_VIEWER = [Role::ADMIN, Role::STUDENT, Role::WS_GLOBAL_SALES_MANAGER, Role::WS_COUNTRY_MANAGER, Role::AGENT, Role::SCHOOL_ACCOUNT];

    public const API_CREATE_APPLICATION_WS_SCHOOL_STATUS = [Role::ADMIN, Role::WS_SCHOOL_ADMIN, Role::WS_GLOBAL_SALES_MANAGER, Role::WS_REGIONAL_MANAGER, Role::WS_COUNTRY_MANAGER, Role::WS_AGENT_REPRESENTATIVE, Role::WS_ASSISTANT, Role::AGENT];

    public const API_CREATE_APPLICATION_STATUS_HISTORY = [Role::ADMIN, Role::WS_SCHOOL_ADMIN, Role::WS_AGENT_REPRESENTATIVE, Role::AGENT];

    public const API_CHANGE_AGENT = [Role::ADMIN, Role::WS_SCHOOL_ADMIN,Role::WS_ASSISTANT];

    public const API_USER_MANAGEMENT_AUTH_HISTORY = [Role::ADMIN, Role::WS_SCHOOL_ADMIN, Role::WS_GLOBAL_SALES_MANAGER, Role::WS_AGENT_REPRESENTATIVE];

    public const API_SEARCH_SCHOOLS_APPCENTER = [Role::ADMIN, Role::WS_SCHOOL_ADMIN, Role::WS_GLOBAL_SALES_MANAGER,
        Role::WS_REGIONAL_MANAGER, Role::WS_COUNTRY_MANAGER, Role::WS_AGENT_REPRESENTATIVE,
        Role::AGENT, Role::WS_ASSISTANT, Role::SCHOOL_ACCOUNT];

    public const API_SCHOOLS_RECORDS = [
        Role::ADMIN,
        Role::WS_SCHOOL_ADMIN
    ];

    // Agent Referral Analytics - Agents see their own, Admins see all
    public const API_AGENT_REFERRAL = [
        Role::ADMIN,
        Role::WS_SCHOOL_ADMIN,
        Role::WS_GLOBAL_SALES_MANAGER,
        Role::WS_REGIONAL_MANAGER,
        Role::WS_COUNTRY_MANAGER,
        Role::WS_AGENT_REPRESENTATIVE,
        Role::AGENT
    ];

    // Admin Referral Analytics - Agents see own analytics, Admins see any agent
    // Used for routes: /referral/admin/agent/{agentId}/analytics and /students
    // Controller validates: agents can only view their own data
    public const API_ADMIN_REFERRAL = [
        Role::ADMIN,
        Role::AGENT
    ];

    public static function ensureRoute(array $roles): string
    {
        return UserHasRole::class.':'.implode(',', $roles);
    }
}
