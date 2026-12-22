import { Link } from "@inertiajs/react";
import { route } from "ziggy-js";


export default function CounterShow() {
    return <>
       <header>
          <h2>Counter detail</h2> <Link href={route('counter.index')}>Counter</Link>
       </header>
    </>
}