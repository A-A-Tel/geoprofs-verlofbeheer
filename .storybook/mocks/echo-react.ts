import { fn } from 'storybook/test';

export const mockChannel = {
    listen: fn().mockReturnThis(),
    notification: fn().mockReturnThis(),
    stopListening: fn().mockReturnThis(),
    error: fn().mockReturnThis(),
};

export const configureEcho = fn();

export const useEcho = fn(() => ({
    leaveChannel: fn(),
    leave: fn(),
    stopListening: fn(),
    listen: fn(),
}));

export const useEchoPublic = fn(() => mockChannel);
export const useEchoPresence = fn(() => mockChannel);
export const useEchoNotification = fn(() => mockChannel);

export const useConnectionStatus = fn(() => 'connected');

export const echo = fn(() => ({
    private: fn(() => mockChannel),
    channel: fn(() => mockChannel),
    join: fn(() => mockChannel),
    leave: fn(),
    connectionStatus: fn(() => 'connected'),
}));
