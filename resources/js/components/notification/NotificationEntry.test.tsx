import { NotificationEntry } from '@/components/notification/NotificationEntry';
import { authTemplate } from '@/helpers/storybook';
import { RoleLevel } from '@/types';
import '@testing-library/jest-dom/vitest';
import { fireEvent, render, screen } from '@testing-library/react';
import { describe, expect, it, vi } from 'vitest';
import { InertiaMockProvider } from '../../../../.storybook/mocks/inertia';

vi.hoisted(() => {
    if (!('AnimationEvent' in window)) {
        Object.defineProperty(window, 'AnimationEvent', {
            value: class AnimationEvent extends Event {},
            writable: true,
        });
    }
});

vi.mock('@/routes/', () => ({
    logout: () => ({
        url: '/logout',
        method: 'post',
    }),
}));

export type NotificationEntryTestProps = {
    messageContent: string;
};

export function renderNotificationEntry({ messageContent }: NotificationEntryTestProps) {
    const auth = authTemplate(RoleLevel.Manager);

    return render(
        <InertiaMockProvider value={{ props: { auth: auth } }}>
            <NotificationEntry key={1} message={messageContent} />
        </InertiaMockProvider>,
    );
}

describe('Notification Entry', () => {
    it('renders message correctly', () => {
        renderNotificationEntry({ messageContent: 'hallooooo' });

        const bar = screen.getByTestId('notification-progress');
        expect(bar).toBeInTheDocument();
        expect(screen.getByTestId('notification-message')).not.toBeEmptyDOMElement();
    });

    it('Notification disappears when the timer bar is finished', () => {
        renderNotificationEntry({ messageContent: 'hallooooo' });

        fireEvent.animationEnd(screen.getByTestId('notification-progress'));

        expect(screen.queryByTestId('notification-progress')).not.toBeInTheDocument();
    });

    it('Notification text cuts off after 2 lines', () => {
        renderNotificationEntry({ messageContent: 'hallooooo' });

        expect(screen.getByTestId('notification-message')).toHaveClass('line-clamp-2');
    });
});
