
import { createSlice } from "@reduxjs/toolkit";
import type { PayloadAction } from "@reduxjs/toolkit";

export interface CategoryState {
    deleteIds: number[];
}

const initialState: CategoryState = {
    deleteIds: [],
};

export const categorySlice = createSlice({
    name: "category",
    initialState,
    reducers: {
        toggleDeleteIdAction: (state, action: PayloadAction<number>) => {
            const id = action.payload;

            if (state.deleteIds.includes(id)) {
                state.deleteIds = state.deleteIds.filter(
                    (item) => item !== id
                );
            } else {
                state.deleteIds.push(id);
            }
        },

        setDeleteIdsAllAction: (state, action: PayloadAction<number[]>) => {
            const allSelected = action.payload.every((id) =>
                state.deleteIds.includes(id)
            );

            state.deleteIds = allSelected ? [] : action.payload;
        },

        setDeleteIds: (state, action: PayloadAction<number[]>) => {
            state.deleteIds = action.payload;
        },

        removeSelectedIdAction: (state, action: PayloadAction<number>) => {
            state.deleteIds = state.deleteIds.filter(id => id !== action.payload);
        },


        clearDeleteIds: (state) => {
            state.deleteIds = [];
        },
    },
});

export const {
    toggleDeleteIdAction,
    setDeleteIds,
    clearDeleteIds, 
    setDeleteIdsAllAction,
    removeSelectedIdAction
} = categorySlice.actions;

export default categorySlice.reducer;
