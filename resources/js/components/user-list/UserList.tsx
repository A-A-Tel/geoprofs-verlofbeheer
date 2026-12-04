import { UserListEntry } from '@/components/user-list/UserListEntry';
import { create } from '@/routes/users';
import { User } from '@/types';
import { Link } from '@inertiajs/react';

export type UserListOverviewProps = {
    users: User[];
};

export function UserList({ users }: UserListOverviewProps) {
    return (
        <div className={'flex flex-col'}>
            <Link className={'ml-5 w-65'} href={create()}>
                <button className={'bg-secondary text-text-primary w-65 rounded-md p-1'}>Nieuwe gebruiker aanmaken</button>
            </Link>
            <div className="flex flex-wrap items-center gap-3 p-5">
                {users.map((user) => (
                    <UserListEntry key={user.id} id={user.id} first_name={user.data.first_name} last_name={user.data.last_name} />
                ))}
            </div>
        </div>
    );
}
