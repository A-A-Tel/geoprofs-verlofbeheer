import { InfoPopup, InfoPopupData } from '@/components/info-popup/InfoPopup';
import { Sidebar } from '@/components/sidebar';
import { UserList } from '@/components/user-list';
import { useTypedPage } from '@/hooks/typedPage';
import { Action, Status, UserData } from '@/types/types';
import { useEffect, useState } from 'react';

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

    const status = new URL(url, location.origin).searchParams.get('status') as Status | null;
    const action = new URL(url, location.origin).searchParams.get('action') as Action | null;

    useEffect(() => {
        if (status === 'success') {
            const message = action !== null ? getActionMessage(action) : 'behandeld';

            setPopup({
                title: 'Gelukt!',
                content: `Gebruiker ${message}, het wachtwoord is gekopieerd naar klembord.`,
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
