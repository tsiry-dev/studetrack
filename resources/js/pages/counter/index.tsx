import { Link } from "@inertiajs/react";
import { route } from "ziggy-js";

export default function Counter() {
    return <>
       <header>
          <h2>Counter page</h2> <Link href={route('counter.show')}>Detail</Link>
       </header>
    </>
}