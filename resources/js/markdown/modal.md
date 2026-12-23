 import { 
    Dialog, 
    DialogContent, 
    DialogDescription, 
    DialogFooter, 
    DialogHeader, 
    DialogTitle 
} from "@/components/ui/dialog";


 #  <Dialog open={open} onOpenChange={setOpen}>
        <DialogContent size="lg">
            <DialogHeader>
                <DialogTitle>Nouvelle catégorie</DialogTitle>
                <DialogDescription>
                    Créer une nouvelle catégorie pour vos vagues de formation.
                </DialogDescription>
            </DialogHeader>

            {/* Contenu vide volontairement */}
            <CategoryCreate />

            <DialogFooter>
                <Button
                    variant="outline"
                    onClick={() => setOpen(false)}
                >
                    Annuler
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>