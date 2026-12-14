import type { Meta, StoryObj } from '@storybook/react-vite';
import { UserListEntry } from './UserListEntry';

const meta: Meta<typeof UserListEntry> = {
    title: 'Users/UserListEntry',
    component: UserListEntry,
    parameters: {
        layout: 'centered',
    },
    argTypes: {
        first_name: { control: 'text' },
        last_name: { control: 'text' },
        id: { control: 'number' },
    },
    args: {
        id: 1,
        first_name: 'Jan',
        last_name: 'de Vries',
    },
};

export default meta;
type Story = StoryObj<typeof UserListEntry>;

export const Default: Story = {};
