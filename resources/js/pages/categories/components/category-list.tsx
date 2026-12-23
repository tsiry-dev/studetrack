
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from "@/components/ui/table";
import type { CategoryWave } from "../types/type";
import CategoryItem from "./category-item";
import { useDispatch, useSelector } from "react-redux";
import { RootState } from "@/app/store";
import { Button } from "@/components/ui/button";
import { ListChecks, LoaderCircle, Trash2 } from "lucide-react";
import { clearDeleteIds, setDeleteIdsAllAction } from "@/app/features/categorySlice";
import { useForm } from "@inertiajs/react";
import { route } from "ziggy-js";
import { useState } from "react";
import ConfirmDelete from "@/components/confirm-delete";


interface CategoryListProps {
    categories: CategoryWave[];
}

export default function CategoryList({ categories }: CategoryListProps) {
    const [deleteConfirm, setDeleteConfirm] = useState<boolean>(false);
    const { deleteIds } = useSelector((state: RootState) => state.category);
    const { setData, delete: destroy, processing } = useForm<{
        ids: number[];
    }>({
        ids: [],
    });
    const dispatch = useDispatch();

    const handleSelectedAllToggle = () => {
        dispatch(
            setDeleteIdsAllAction(
                categories.map((category) => category.id)
            )
        );
    }

    const handleDeleteSelected = () => {
        setData("ids", deleteIds);

        destroy(route("categories.bulk-delete"), {
            preserveScroll: true,
            onSuccess: () => {
                dispatch(clearDeleteIds());
                setDeleteConfirm(false);
            },
        });
    };

    return (<>
        {deleteIds.length > 0 && (
            <div className="flex items-center justify-between gap-3">
                <div className="flex items-center gap-4">
                    <div className="text-sm text-muted-foreground">
                        <span className="font-semibold text-foreground">
                            {deleteIds.length}
                        </span>{" "}
                        catégorie(s) sélectionnée(s)
                    </div>
                    <div onClick={handleSelectedAllToggle} className="flex items-center gap-2 text-sm  text-chart-3 cursor-pointer">
                        <ListChecks className="size-4" />
                        <span>
                          {deleteIds.length === categories.length ?
                           "Déselectioner"
                           :
                           "Sélectionner tous"
                          }
                        </span>
                    </div>
                </div>

            
                <Button
                    variant="destructive"
                    size="sm"
                    disabled={processing}
                    onClick={() => setDeleteConfirm(true)}
                >
                    {processing ? (
                        <LoaderCircle className="mr-2 size-4 animate-spin" />
                    ) : (
                        <Trash2 className="mr-2 size-4" />
                    )}

                    {processing
                        ? "Suppression..."
                        : `Supprimer la sélection (${deleteIds.length})`}
                </Button>
            </div>
        )}

        <div className="rounded-lg border">
            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead className="w-20">Selectionner</TableHead>
                        <TableHead className="w-20">ID</TableHead>
                        <TableHead>Nom de la catégorie</TableHead>
                        <TableHead className="w-20 text-right">Actions</TableHead>
                    </TableRow>
                </TableHeader>

                <TableBody>
                    {categories.length > 0 ? (
                        categories.map((category) => (
                           <CategoryItem key={category.id}  category={category} />
                        ))
                    ) : (
                        <TableRow>
                            <TableCell
                                colSpan={3}
                                className="h-24 text-center text-muted-foreground"
                            >
                                Aucune catégorie trouvée.
                            </TableCell>
                        </TableRow>
                    )}
                </TableBody>
            </Table>
        </div>

        {/* confirm deletes  */}
        <ConfirmDelete
            open={deleteConfirm}
            onOpenChange={setDeleteConfirm}
            title="Confirmer la suppression"
            description={`Voulez-vous vraiment supprimer les categories selectionner ?`}
            onConfirm={handleDeleteSelected}
            pending={processing}
        />
    </>
    );
}
