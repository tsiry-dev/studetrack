# <ConfirmDelete
    open={deleteOpen}
    onOpenChange={setDeleteOpen}
    title="Confirmer la suppression"
    description={`Voulez-vous vraiment supprimer la catégorie "${category.title}" ?`}
    onConfirm={handleDelete}
    pending={processing}
/>