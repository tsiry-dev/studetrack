import { useForm } from "@inertiajs/react";
import { LoaderCircle } from "lucide-react";

import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Button } from "@/components/ui/button";
import { route } from "ziggy-js";

interface CategoryCreateProps {
    onSuccess?: () => void;
}

interface CategoryForm {
    title: string;
}

export default function CategoryCreate({ onSuccess }: CategoryCreateProps) {
    const { data, setData, post, processing, errors, reset } =
        useForm<CategoryForm>({
            title: "",
        });

    const handleSubmit = (e: React.FormEvent<HTMLFormElement>) => {
        e.preventDefault();

        post(route("categories.store"), {
            preserveScroll: true,
            onSuccess: () => {
                reset();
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

            <div className="flex justify-end gap-3">
                <Button
                    type="submit"
                    disabled={processing || !data.title.trim()}
                >
                    {processing && (
                        <LoaderCircle className="mr-2 size-4 animate-spin" />
                    )}

                    {processing ? "Création..." : "Créer la catégorie"}
                </Button>
            </div>
        </form>
    );
}