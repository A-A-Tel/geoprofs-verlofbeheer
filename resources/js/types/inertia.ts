import { Role, UserData, UserSetting } from '@/types/index';

export type Auth = {
    user: UserData;
    settings: UserSetting;
    role: Role;
    pending_leaves: string;
};

export type Method = 'delete' | 'get' | 'patch' | 'post' | 'put';

export interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

export interface PaginatedResponse<T> {
    data: T[];
    links: PaginationLink[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number | null;
    to: number | null;
    path: string;
    first_page_url: string;
    last_page_url: string;
    next_page_url: string | null;
    prev_page_url: string | null;
}
