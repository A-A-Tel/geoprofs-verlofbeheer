import '@testing-library/jest-dom/vitest';
import { render, screen } from '@testing-library/react';
import { describe, expect, it, vi } from 'vitest';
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

export function renderNotificationEntry({ messageContent }: NotificationEntryTestProps) {
    const auth = authTemplate(RoleLevel.Manager);

    render(
        <InertiaMockProvider value={{ props: { auth: auth } }}>
            <NotificationEntry message={messageContent} />
        </InertiaMockProvider>,
    );
}



describe('Notification Entry', () => {
    it('renders message correctly', () => {
        renderNotificationEntry({messageContent: 'Test render bericht!!!'});

        expect(screen.getByText('Test render bericht!!!')).toBeInTheDocument();
    });
    it('Notification disappears after 10 seconds', () => {
        renderNotificationEntry({
            messageContent:
                'hallooooo',
        });
        expect(
            screen.getByText(
                'Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo',
            ),
        ).toBeInTheDocument();
    });
});
