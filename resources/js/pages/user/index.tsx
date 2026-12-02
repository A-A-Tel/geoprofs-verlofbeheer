import { InfoPopup, InfoPopupData } from '@/components/info-popup/InfoPopup';
import { Sidebar } from '@/components/sidebar';
import { UserList } from '@/components/user-list';
import { useTypedPage } from '@/hooks/typedPage';
import { Action, Status, UserData } from '@/types/types';
import { useEffect, useState } from 'react';
import { serializeAction } from '@/helpers/serializationHelpers';

type PasswordChangeState = "changed" | "unchanged";

type UserOverviewProps = {
    users: UserData[];
};

function getActionMessage(action: Action): string {
    switch (action) {
        case 'store':
            return 'aangemaakt';
        case 'update':
            return 'bewerkt';
        case 'destroy':
            return 'verwijderd';
    }
}

export default function Index({ users }: UserOverviewProps) {
    const [popup, setPopup] = useState<InfoPopupData>({ content: '', title: '', isOpen: false });

    const { url } = useTypedPage();

    const urlParams = new URL(url, location.origin);
    const status = urlParams.searchParams.get('status') as Status | null;
    const action = urlParams.searchParams.get('action') as Action | null;
    const passwordState = urlParams.searchParams.get('password') as PasswordChangeState | null;

    useEffect(() => {
        if (status === 'success') {
            const actionMessage = serializeAction(action);
            const isPasswordChanged = passwordState === 'changed'

            setPopup({
                title: 'Gelukt!',
                content: `Gebruiker ${actionMessage}${
                    isPasswordChanged
                        ? ', het wachtwoord is gekopieerd naar klembord.'
                        : '.'
                }`,
                isOpen: true,
            });
        }
    }, [action, status]);

    const closePopup = () => {
        setPopup((popup) => ({
            ...popup,
            isOpen: false,
        }));
    };
    return (
        <Sidebar>
            <InfoPopup title={popup.title} content={popup.content} isOpen={popup.isOpen} onClose={closePopup} />
            <UserList users={users} />
        </Sidebar>
    );
}
