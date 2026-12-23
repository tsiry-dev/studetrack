import AppContainer from "@/components/ui/app-container";
import { Button } from "@/components/ui/button";
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from "@/components/ui/dialog";
import { Input } from "@/components/ui/input";
import { Head } from "@inertiajs/react";
import { BookOpen, List, Plus, Search, Users, X } from "lucide-react";
import { useMemo, useState } from "react";
import { route } from "ziggy-js";
import CategoryCreate from "./components/category-create";
import type { CategoryWave } from "./types/type";
import CategoryList from "./components/category-list";
import { Badge } from "@/components/ui/badge";

type CategoryWaveProps = {
   categories: CategoryWave[];
}

export default function CategoryWave({ categories }: CategoryWaveProps) {
  const [open, setOpen] = useState<boolean>(false);
  const [search, setSearch] = useState<string>("");

      const filteredCategories = useMemo(() => {
        const query = search.trim().toLowerCase();

        if (!query) return categories;

        return categories.filter((category) =>
            category.title.toLowerCase().includes(query)
        );
    }, [categories, search]);

    return (
        <AppContainer>
            <Head title="Categories" />

            <div className="space-y-6">
                {/* Toolbar */}
                <div className="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    {/* Search */}
                    <div className="flex gap-2 items-center">
                        <div className="relative w-full sm:max-w-sm">
                            <Search className="absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />

                            <Input
                                value={search}
                                onChange={(e) => setSearch(e.target.value)}
                                placeholder="Rechercher une catégorie..."
                                className="pl-9"
                                maxLength={30}
                            />
                        </div>
                        {search.trim() !== "" && (
                            <Badge className="flex items-center gap-2" variant="secondary">
                                Recherche : <strong className="font-extrabold text-sm">{search}</strong>

                                <button
                                    type="button"
                                    onClick={() => setSearch("")}
                                    aria-label="Effacer la recherche"
                                    className="rounded-full hover:text-destructive"
                                >
                                    <X className="size-3.5" />
                                </button>
                            </Badge>
                        )}
                        
                    </div>

                    {/* New category */}
                    <Button onClick={() => setOpen(true)}>
                        <Plus className="size-5" />
                        Novelle category
                    </Button>
                </div>

                <CategoryList categories={filteredCategories}/>
            </div>

            {/* Modal */}
            <Dialog open={open} onOpenChange={setOpen}>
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
        </AppContainer>
    );
}

CategoryWave.layout = {
    breadcrumbs: [
        {
            title: "Categories",
            href: route("categories.index"),
        },
        {
            title: "Listes",
        },
    ],
};