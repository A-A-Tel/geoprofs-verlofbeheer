import { type Department, RoleLevel, StaticDepartments, type User } from '@/types/propObjects';
import type { Meta, StoryObj } from '@storybook/react-vite';
import { UserCreationModal } from './UserCreationModal';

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

const departments: Department[] = [
    makeDepartment(StaticDepartments.Ict, 'ICT'),
    makeDepartment(StaticDepartments.Office, 'Office'),
    makeDepartment(101, 'Landmeten'),
    makeDepartment(102, 'GIS'),
    makeDepartment(103, 'Verkoop'),
];

const users: User[] = [
    makeUser(1, RoleLevel.Manager, 101, 'Jan', 'de Vries'),
    makeUser(2, RoleLevel.Manager, 101, 'Sanne', 'Jansen'),
    makeUser(3, RoleLevel.Manager, 102, 'Pieter', 'Bakker'),
    makeUser(4, RoleLevel.Employee, 101, 'Fatima', 'El Amrani'),
    makeUser(5, RoleLevel.DepartmentManager, 103, 'Lucas', 'van den Berg'),
];

const meta: Meta<typeof UserCreationModal> = {
    title: 'Users/UserCreationModal',
    component: UserCreationModal,
    parameters: {
        layout: 'fullscreen',
    },
    args: {
        departments,
        users,
    },
    decorators: [
        (Story) => (
            <div className="bg-background flex min-h-screen justify-center w-full p-8">
                <Story />
            </div>
        ),
    ],
};

export default meta;
type Story = StoryObj<typeof UserCreationModal>;

export const Default: Story = {};

