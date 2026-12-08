import { InfoPopup } from '@/components/info-popup/InfoPopup';
import { Sidebar } from '@/components/sidebar';
import { UserList } from '@/components/user-list';
import { serializeAction } from '@/helpers/serializationHelpers';
import { useTypedPage } from '@/hooks/typedPage';
import { Action, Status, User } from '@/types/propObjects';
import { router } from '@inertiajs/react';

type PasswordChangeState = 'changed' | 'unchanged';

type UserOverviewProps = {
    users: User[];
};

export default function Index({ users }: UserOverviewProps) {
    const { url } = useTypedPage();

    const currentUrl = new URL(url, location.origin);
    const action = currentUrl.searchParams.get('action') as Action | null;
    const status = currentUrl.searchParams.get('status') as Status | null;
    const passwordChangedState = currentUrl.searchParams.get('password') as PasswordChangeState | null;

    const closePopup = () => {
        const nextUrl = new URL(currentUrl);
        nextUrl.searchParams.delete('status');
        nextUrl.searchParams.delete('action');

        router.replace({
            url: nextUrl.pathname + nextUrl.search,
            preserveState: true,
            preserveScroll: true,
        });
    };

    return (
        <>
            <InfoPopup
                title="Gelukt!"
                content={`Verlofaanvraag ${serializeAction(action)}${
                    passwordChangedState === 'changed' ? ', het wachtwoord is gekopieerd naar het klembord' : '.'
                }`}
                isOpen={status === 'success'}
                onClose={closePopup}
            />
            <Sidebar>
                <UserList users={users} />
            </Sidebar>
        </>
    );
}
