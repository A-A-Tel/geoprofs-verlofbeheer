import type { Meta, StoryObj } from '@storybook/react-vite';
import { LoginModal } from './LoginModal';

const meta: Meta<typeof LoginModal> = {
    title: 'Login/Pagination',
    component: LoginModal,
    parameters: {
        layout: 'fullscreen',
    },
    decorators: [
        (Story) => (
            <div className="bg-background w-full">
                <Story />
            </div>
        ),
    ],
};

export default meta;
type Story = StoryObj<typeof LoginModal>;

export const Default: Story = {};
