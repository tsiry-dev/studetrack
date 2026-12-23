import {
    Dialog,
    DialogContent,
    DialogHeader,
    DialogTitle,
    DialogDescription,
} from "@/components/ui/dialog";

import { ArrowLeft, ShieldAlert } from "lucide-react";
import { Button } from "@/components/ui/button";


export default function Forbidden() {
    return (
        <Dialog open>
            <DialogContent
                className="sm:max-w-md"
            >
                <DialogHeader className="items-center text-center">
                    <div className="rounded-full bg-destructive/10 p-3">
                        <ShieldAlert className="size-8 text-destructive" />
                    </div>

                    <DialogTitle>
                        Accès refusé
                    </DialogTitle>

                    <DialogDescription>
                        Vous n'avez pas les autorisations nécessaires
                        pour accéder ou faire cette operations.
                    </DialogDescription>
                </DialogHeader>

                <Button
                    onClick={() => window.history.back()}
                    className="w-full"
                >
                   <ArrowLeft />  Retour
                </Button>
            </DialogContent>
        </Dialog>
    );
}