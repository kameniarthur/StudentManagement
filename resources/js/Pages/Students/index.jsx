import { usePage } from "@inertiajs/react"

export default function Students(){
    const { name, last_name } = usePage().props;
    return (
        <div>
            <h1>Students Page</h1>
            <p>abc {name}</p>
            <p>bb {last_name}</p>
        </div>
    )
}