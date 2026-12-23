
import { Slot } from "@radix-ui/react-slot";
import { MoreHorizontal } from "lucide-react";
import * as React from "react";

import { cn } from "@/lib/utils";

function Breadcrumb({ className, ...props }: React.ComponentProps<"nav">) {
    return (
        <nav
            aria-label="breadcrumb"
            data-slot="breadcrumb"
            className={cn("w-full", className)}
            {...props}
        />
    );
}

function BreadcrumbList({
    className,
    ...props
}: React.ComponentProps<"ol">) {
    return (
        <ol
            data-slot="breadcrumb-list"
            className={cn(
                "flex w-fit flex-wrap items-center gap-1",
                "rounded-md border border-border/60",
                "bg-muted/50 px-2 py-1",
                "text-sm text-muted-foreground",
                "break-words sm:gap-1.5",
                className
            )}
            {...props}
        />
    );
}

function BreadcrumbItem({
    className,
    ...props
}: React.ComponentProps<"li">) {
    return (
        <li
            data-slot="breadcrumb-item"
            className={cn(
                "inline-flex items-center gap-1",
                className
            )}
            {...props}
        />
    );
}

function BreadcrumbLink({
    asChild,
    className,
    ...props
}: React.ComponentProps<"a"> & {
    asChild?: boolean;
}) {
    const Comp = asChild ? Slot : "a";

    return (
        <Comp
            data-slot="breadcrumb-link"
            className={cn(
                "inline-flex items-center",
                "rounded-sm px-1 py-0.5",
                "font-medium text-muted-foreground",
                "transition-colors duration-200",
                "hover:text-foreground",
                "focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring",
                className
            )}
            {...props}
        />
    );
}

function BreadcrumbPage({
    className,
    ...props
}: React.ComponentProps<"span">) {
    return (
        <span
            data-slot="breadcrumb-page"
            role="link"
            aria-disabled="true"
            aria-current="page"
            className={cn(
                "inline-flex items-center",
                "px-1 py-0.5",
                "font-semibold text-foreground",
                className
            )}
            {...props}
        />
    );
}

function BreadcrumbSeparator({
    children,
    className,
    ...props
}: React.ComponentProps<"li">) {
    return (
        <li
            data-slot="breadcrumb-separator"
            role="presentation"
            aria-hidden="true"
            className={cn(
                "flex items-center justify-center px-0.5",
                "text-muted-foreground/50 font-normal",
                className
            )}
            {...props}
        >
            {children ?? "/"}
        </li>
    );
}

function BreadcrumbEllipsis({
    className,
    ...props
}: React.ComponentProps<"span">) {
    return (
        <span
            data-slot="breadcrumb-ellipsis"
            role="presentation"
            aria-hidden="true"
            className={cn(
                "flex size-6 items-center justify-center",
                "rounded-sm text-muted-foreground",
                "hover:bg-accent",
                className
            )}
            {...props}
        >
            <MoreHorizontal className="size-4" />
            <span className="sr-only">More</span>
        </span>
    );
}

export {
    Breadcrumb,
    BreadcrumbList,
    BreadcrumbItem,
    BreadcrumbLink,
    BreadcrumbPage,
    BreadcrumbSeparator,
    BreadcrumbEllipsis,
};
