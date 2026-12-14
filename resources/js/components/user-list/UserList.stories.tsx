import type { User } from '@/types';
import type { Meta, StoryObj } from '@storybook/react-vite';
import { UserList } from './UserList';

const makeUser = (id: number, first_name: string, last_name: string): User =>
    ({
        id,
        data: { first_name, last_name },
    }) as User;

const sampleUsers: User[] = [
    makeUser(1, 'Regu', 'Larjoe'),
    makeUser(2, 'Man', 'Ager'),
    makeUser(3, 'Office', 'Manager'),
    makeUser(4, 'Kan', 'Toor'),
];

const meta: Meta<typeof UserList> = {
    title: 'Users/UserList',
    component: UserList,
    parameters: {
        layout: 'padded',
    },
    args: {
        users: sampleUsers,
    },
};

export default meta;
type Story = StoryObj<typeof UserList>;

export const Default: Story = {};

export const Empty: Story = {
    args: { users: [] },
};

export const SingleUser: Story = {
    args: { users: [makeUser(1, 'Regu', 'Larjoe')] },
};

