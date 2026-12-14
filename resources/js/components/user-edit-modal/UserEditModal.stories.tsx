import { type Department, RoleLevel, StaticDepartments, type User } from '@/types/propObjects';
import type { Meta, StoryObj } from '@storybook/react-vite';
import { UserEditModal } from './UserEditModal';

const makeDepartment = (id: number, name: string): Department =>
    ({
        id,
        name,
    }) as Department;

const makeUser = (id: number, role_id: RoleLevel, department_id: number, first_name: string, last_name: string): User =>
    ({
        id,
        role_id,
        department_id,
        data: { user_id: id, first_name, last_name },
    }) as User;

const makeEditUser = (id: number, role_id: RoleLevel, department_id: number, first_name: string, last_name: string): User =>
    ({
        id,
        role_id,
        department_id,
        email: `${first_name.toLowerCase()}@geoprofs.nl`,
        data: {
            user_id: id,
            first_name,
            last_name,
            started_service_on: '2023-03-01 00:00:00',
            annual_leave_days: 25,
            phone_number: '0612345678',
        },
    }) as User;

const departments: Department[] = [
    makeDepartment(100, 'Geodussy'),
];

const users: User[] = [
    makeUser(1, RoleLevel.Manager, 100, 'Regu', 'Larjoe'),
];

const meta: Meta<typeof UserEditModal> = {
    title: 'Users/UserEditModal',
    component: UserEditModal,
    parameters: {
        layout: 'fullscreen',
    },
    args: {
        departments,
        users,
        user: makeEditUser(4, RoleLevel.Employee, 101, 'Regu', 'Larjoe'),
    },
    decorators: [
        (Story) => (
            <div className="bg-background flex min-h-screen w-full justify-center p-8">
                <div className="w-full md:w-1/2">
                    <Story />
                </div>
            </div>
        ),
    ],
};

export default meta;
type Story = StoryObj<typeof UserEditModal>;

export const Default: Story = {};
