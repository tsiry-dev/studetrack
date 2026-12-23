import {
    TableCell,
    TableRow,
} from "@/components/ui/table";
import type { CategoryWave } from "../types/type"
import { 
    DropdownMenu, 
    DropdownMenuContent, 
    DropdownMenuItem, 
    DropdownMenuSeparator, 
    DropdownMenuTrigger 
} from "@/components/ui/dropdown-menu";
import { MoreHorizontal, Pencil, Trash2 } from "lucide-react";
import { Button } from "@/components/ui/button";

 import { 
    Dialog, 
    DialogContent, 
    DialogDescription, 
    DialogFooter, 
    DialogHeader, 
    DialogTitle 
} from "@/components/ui/dialog";
import { useState } from "react";
import CategoryEdit from "./category-edit";
import ConfirmDelete from "@/components/confirm-delete";
import { route } from "ziggy-js";
import { router, useForm } from "@inertiajs/react";
import { Checkbox } from "@/components/ui/checkbox";
import { cn } from "@/lib/utils";
import { useDispatch, useSelector } from "react-redux";
import { removeSelectedIdAction, toggleDeleteIdAction } from "@/app/features/categorySlice";
import { AppDispatch, RootState } from "@/app/store";


interface CategoryItemProps {
    category: CategoryWave
}

export default function CategoryItem({ category }: CategoryItemProps) {
    const [categoryEdit, setCategoryEdit] = useState<CategoryWave|null>(null);
    const [deleteOpen, setDeleteOpen] = useState<boolean>(false);
    const { delete: destroy, processing } = useForm({});
    const {deleteIds } = useSelector((state: RootState) => state.category);
    const dispatch = useDispatch<AppDispatch>();

    const handleDelete = () => {
        destroy(route("categories.delete", category.id), {
            preserveScroll: true,
            onSuccess: () => {
                setDeleteOpen(false);
                dispatch(removeSelectedIdAction(category.id))
            },
        });
    }

    return (<>
        <TableRow key={category.id} className="group">
            <TableCell className="w-10">
                <Checkbox
                    checked={deleteIds.includes(category.id)}
                    onCheckedChange={() => dispatch(toggleDeleteIdAction(category.id))}
                    className={cn(
                        "opacity-0 transition-opacity",
                        deleteIds.includes(category.id)
                            ? "opacity-100"
                            : "group-hover:opacity-100 group-focus-within:opacity-100"
                    )}
                    aria-label={`Sélectionner ${category.title}`}
                />
            </TableCell>

            <TableCell className="font-medium">
                #{category.id}
            </TableCell>

            <TableCell>{category.title}</TableCell>

            <TableCell className="text-right">
                <DropdownMenu>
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
                            onClick={() => setCategoryEdit(category)}
                        >
                            <Pencil className="mr-2 size-4" />
                            Modifier
                        </DropdownMenuItem>

                        <DropdownMenuSeparator />

                    <DropdownMenuItem
                        variant="destructive"
                        onClick={() => setDeleteOpen(true)}
                    >
                        <Trash2 className="mr-2 size-4" />
                        Supprimer
                    </DropdownMenuItem>
                    </DropdownMenuContent>
                </DropdownMenu>
            </TableCell>
        </TableRow>

         {/* Update  */}
        <Dialog 
            open={!!categoryEdit} 
            onOpenChange={(open) => setCategoryEdit(open ? category : null)}
        >
            <DialogContent size="lg">
                <DialogHeader>
                    <DialogTitle>Nouvelle catégorie</DialogTitle>
                    <DialogDescription>
                        Créer une nouvelle catégorie pour vos vagues de formation.
                    </DialogDescription>
                </DialogHeader>

                <CategoryEdit category={category}/>

                <DialogFooter>
                    <Button
                        variant="outline"
                        onClick={() => setCategoryEdit(null)}
                    >
                        Annuler
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>

        {/* confirm delete  */}
        <ConfirmDelete
            open={deleteOpen}
            onOpenChange={setDeleteOpen}
            title="Confirmer la suppression"
            description={`Voulez-vous vraiment supprimer la catégorie "${category.title}" ?`}
            onConfirm={handleDelete}
            pending={processing}
        />
    </>)
}