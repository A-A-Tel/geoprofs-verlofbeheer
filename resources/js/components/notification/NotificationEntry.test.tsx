import '@testing-library/jest-dom/vitest';
import { fireEvent, render, screen } from '@testing-library/react';
import { describe, expect, it, vi } from 'vitest';
import { InertiaMockProvider } from '../../../../.storybook/mocks/inertia';
import { NotificationEntry } from '@/components/notification/NotificationEntry';
import { authTemplate } from '@/helpers/storybook';
import { RoleLevel } from '@/types';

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
            <NotificationEntry message={messageContent} />
        </InertiaMockProvider>,
    );
}

describe('Notification Entry', () => {
    it('renders message correctly', () => {
        renderNotificationEntry({ messageContent: 'Test render bericht!!!' });

        expect(screen.getByText('Test render bericht!!!')).toBeInTheDocument();
    });

    it('Notification disappears when the timer bar is finished', () => {
        const { container } = renderNotificationEntry({ messageContent: 'hallooooo' });

        expect(screen.getByText('hallooooo')).toBeInTheDocument();

        fireEvent.animationEnd(container.querySelector('.animate-shrink-left')!);

        expect(screen.queryByText('hallooooo')).not.toBeInTheDocument();
    });

    it('Notification text cuts off after 2 lines', () => {
        renderNotificationEntry({
            messageContent:
                'Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo',
        });

        expect(
            screen.getByText(
                'Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo',
            ),
        ).toHaveClass('line-clamp-2');
    });
});
