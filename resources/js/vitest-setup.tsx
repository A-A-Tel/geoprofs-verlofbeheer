import { vi } from 'vitest';

const mockChannel = {
    listen: vi.fn().mockReturnThis(),
    notification: vi.fn().mockReturnThis(),
    stopListening: vi.fn().mockReturnThis(),
    error: vi.fn().mockReturnThis(),
};

vi.mock('@laravel/echo-react', () => ({
    configureEcho: vi.fn(),
    useEcho: vi.fn(() => ({
        leaveChannel: vi.fn(),
        leave: vi.fn(),
        stopListening: vi.fn(),
        listen: vi.fn(),
    })),
    useEchoPublic: vi.fn(() => mockChannel),
    useEchoPresence: vi.fn(() => mockChannel),
    useEchoNotification: vi.fn(() => mockChannel),
    useConnectionStatus: vi.fn(() => 'connected'),
    echo: vi.fn(() => ({
        private: vi.fn(() => mockChannel),
        channel: vi.fn(() => mockChannel),
        join: vi.fn(() => mockChannel),
        leave: vi.fn(),
        connectionStatus: vi.fn(() => 'connected'),
    })),
}));
