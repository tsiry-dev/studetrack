import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from "@/components/ui/dialog";

import { Button } from "@/components/ui/button";
import { LoaderCircle, Trash2 } from "lucide-react";

interface ConfirmDeleteProps {
    open: boolean;
    onOpenChange: (open: boolean) => void;
    title?: string;
    description?: string;
    onConfirm: () => void;
    pending?: boolean;
}

export default function ConfirmDelete({
    open,
    onOpenChange,
    title = "Confirmer la suppression",
    description = "Voulez-vous vraiment supprimer cet élément?",
    onConfirm,
    pending = false
}: ConfirmDeleteProps) {
    return (
        <Dialog open={open} onOpenChange={onOpenChange}>
            <DialogContent size="lg">
                <DialogHeader>
                    <DialogTitle>{title}</DialogTitle>
                    <DialogDescription>
                        {description} <br /> <span className="text-chart-3">Cette action est irréversible.</span>
                    </DialogDescription>
                </DialogHeader>

                <DialogFooter>
                    <Button
                        variant="outline"
                        onClick={() => onOpenChange(false)}
                    >
                        Annuler
                    </Button>

                    <Button
                        variant="destructive"
                        onClick={onConfirm}
                        disabled={pending}
                    >
                        {pending && <LoaderCircle className="size-4 animate-spin" />}
                        {pending ? "Suppression..." : "Confirmer"}
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    );
}