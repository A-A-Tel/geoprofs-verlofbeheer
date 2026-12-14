import { NotificationList } from '@/components/notification/NotificationList';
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

export function renderNotificationList() {
    const auth = authTemplate(RoleLevel.Manager);

    return render(
        <InertiaMockProvider value={{ props: { auth: auth } }}>
            <NotificationList />
        </InertiaMockProvider>,
    );
}

function getTimerBars() {
    return document.body.querySelectorAll('.animate-shrink-left');
}

describe('Notification List', () => {
    it('renders all notifications', () => {
        renderNotificationList();

        expect(screen.getByText('Testbericht Testbericht Testbericht Testbericht')).toBeInTheDocument();
        expect(screen.getByText('Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo')).toBeInTheDocument();
    });

    it('only remove the notification with their timer finished', () => {
        renderNotificationList();

        fireEvent.animationEnd(getTimerBars()[0]);

        expect(screen.queryByText('Testbericht Testbericht Testbericht Testbericht')).not.toBeInTheDocument();
        expect(screen.getByText('Testbericht Testbericht Testbericht Testbericht')).toBeInTheDocument();
    });
});
