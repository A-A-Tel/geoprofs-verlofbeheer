export enum RoleLevel {
    Employee = 1,
    Manager = 2,
    DepartmentManager = 3,
    OfficeManager = 4,
    Administrator = 5,
}

export enum StaticDepartments {
    Ict = 1,
    Office = 2,
}

export type Department = {
    id: number;
    name: string;
};

export type User = {
    id: number;
    email: string;
    data: UserData;
    setting: UserSetting;
    role_id: RoleLevel;
    department_id: number;
    supervisor_id: number | null;
};

export type UserData = {
    user_id: number;
    first_name: string;
    last_name: string;
    phone_number: string;
    started_service_on: string;
    annual_leave_days: number;
};

export type UserSetting = {
    notification_sound: boolean;
};

export type Role = {
    id: RoleLevel;
    name: string;
    parent?: Role | null;
};

export type LeaveType = {
    id: number;
    name: string;
    uses_leave_days: boolean;
    window: LeaveWindow;
};

export type Leave = {
    id: number;
    type: LeaveType;
    requester: User;
    reason: string;
    start_on: string;
    end_on: string | null;
};

export type Status = 'success' | 'failed';
export type Action = 'store' | 'update' | 'destroy';

export enum LeaveNotificationType {
    Created,
    Forwarded,
    Approved,
    Denied,
}

type ManagerNotificationType = LeaveNotificationType.Created | LeaveNotificationType.Forwarded;

type BaseLeaveNotification = { unused: string };

export type LeaveNotification = BaseLeaveNotification & {
    type: Exclude<LeaveNotificationType, ManagerNotificationType>;
};

export type ManagerLeaveNotification = BaseLeaveNotification & {
    type: ManagerNotificationType;
    leave_id: number;
};

export type Activity = {
    id: number;
    log_name: string;
    description: string;
    subject_type: string;
    subject_id: number;
    event: string;
    causer_type: string;
    causer_id: number;
    attribute_changes: string | Record<string, unknown> | unknown[] | null;
    properties: string | Record<string, unknown> | null;
    created_at: string;
    updated_at: string;
    causer?: User | null;
    subject?: User | null;
};

export enum LeaveWindow {
    CurrentDay,
    SingleDay,
    MultiDay,
}
