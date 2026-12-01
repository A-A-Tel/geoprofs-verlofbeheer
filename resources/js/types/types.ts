export enum RoleLevel {
    Employee = 0,
    Manager = 1,
    DepartmentManager = 2,
    OfficeManager = 3,
    Administrator = 4,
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
    supervisor_id: number;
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
    parent: Role | null;
};

export type LeaveType = {
    id: number;
    name: string;
};

export type Leave = {
    id: number;
    type: LeaveType;
    requester: User;
    reason: string;
};
export type Status = 'success' | 'failed';
export type Action = 'store' | 'update' | 'destroy';
