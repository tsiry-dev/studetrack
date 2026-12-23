
import { useForm } from "@inertiajs/react";
import { LoaderCircle } from "lucide-react";
import { route } from "ziggy-js";

import type { CategoryWave } from "../types/type";

import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Button } from "@/components/ui/button";

interface CategoryUpdateProps {
    category: CategoryWave;
    onSuccess?: () => void;
}

interface CategoryForm {
    title: string;
}

export default function CategoryEdit({
    category,
    onSuccess,
}: CategoryUpdateProps) {
    const { data, setData, put, processing, errors } =
        useForm<CategoryForm>({
            title: category.title,
        });

    const handleSubmit = (e: React.FormEvent<HTMLFormElement>) => {
        e.preventDefault();

        put(route("categories.update",category.id), {
            preserveScroll: true,
            onSuccess: () => {
                onSuccess?.();
            },
        });
    };

    return (
        <form onSubmit={handleSubmit} className="space-y-5">
            <div className="space-y-2">
                <Label htmlFor="title">
                    Nom de la catégorie
                </Label>

                <Input
                    id="title"
                    name="title"
                    placeholder="Ex : Développement Web"
                    value={data.title}
                    onChange={(e) => setData("title", e.target.value)}
                    disabled={processing}
                    aria-invalid={!!errors.title}
                    autoFocus
                />

                {errors.title && (
                    <p className="text-sm text-destructive">
                        {errors.title}
                    </p>
                )}
            </div>

            <div className="flex justify-end">
                <Button
                    type="submit"
                    disabled={processing || !data.title.trim()}
                >
                    {processing && (
                        <LoaderCircle className="mr-2 size-4 animate-spin" />
                    )}

                    {processing ? "Modification..." : "Enregistrer les modifications"}
                </Button>
            </div>
        </form>
    );
}
