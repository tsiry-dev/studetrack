# <DropdownMenu>
    <DropdownMenuTrigger asChild>
        <Button
            variant="ghost"
            size="icon"
            className="size-8"
        >
            <MoreHorizontal className="size-4" />
            <span className="sr-only">Ouvrir les actions</span>
        </Button>
    </DropdownMenuTrigger>

    <DropdownMenuContent align="end">
        <DropdownMenuItem
            onClick={() => console.log("Edit", category.id)}
        >
            <Pencil className="mr-2 size-4" />
            Modifier
        </DropdownMenuItem>

        <DropdownMenuSeparator />

        <DropdownMenuItem
            variant="destructive"
            onClick={() => console.log("Delete", category.id)}
        >
            <Trash2 className="mr-2 size-4" />
            Supprimer
        </DropdownMenuItem>
    </DropdownMenuContent>
</DropdownMenu>