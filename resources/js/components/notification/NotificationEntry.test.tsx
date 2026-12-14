import '@testing-library/jest-dom/vitest';
import { render } from '@testing-library/react';
import { describe, vi } from 'vitest';
import { InertiaMockProvider } from '../../../../.storybook/mocks/inertia';
import { NotificationEntry } from '@/components/notification/NotificationEntry';
import { authTemplate } from '@/helpers/storybook';
import { RoleLevel } from '@/types';

vi.mock('@/routes/', () => ({
    logout: () => ({
        url: '/logout',
        method: 'post',
    }),
}));

export type NotificationEntryTestProps = {
    messageContent: string;
}

export function renderNotificationEntry({ messageContent = 'Notification Text' }: NotificationEntryTestProps) {
    const auth = authTemplate(RoleLevel.Manager);

    render(
        <InertiaMockProvider value={{ props: { auth: auth } }}>
            <NotificationEntry message={messageContent} />
        </InertiaMockProvider>,
    );
}

describe('Notification Entry', () => {

});
