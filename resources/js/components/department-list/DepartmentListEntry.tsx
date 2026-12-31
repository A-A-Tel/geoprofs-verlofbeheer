import { Department } from '@/types';
import EditIcon from '@mui/icons-material/Edit';

export type DepartmentListEntryProps = {
    department: Department
    openFormCallback: (department: Department|undefined) => void
}

export function DepartmentListEntry({ department, openFormCallback }: DepartmentListEntryProps) {
    return <button onClick={() => openFormCallback(department)}>
        <div className={'text-text-primary flex font-bold'}>
            <div className={'bg-primary-light border-text-secondary flex items-center gap-5 rounded-lg border-3 p-5'}>
                    <span className={'text-lg'}>
                        {department.name}
                    </span>
                <EditIcon fontSize="large" />
            </div>
        </div>
    </button>
}
