import { configureStore } from '@reduxjs/toolkit'
import counterReducer from './features/counterSlice'
import categoryReducer  from './features/categorySlice'

export const store = configureStore({
  reducer: {
    counter: counterReducer,
    category: categoryReducer
  }
})

// Infer the `RootState`, `AppDispatch`, and `AppStore` types from the store itself
export type RootState = ReturnType<typeof store.getState>
// Inferred type: {counter: CounterState}
export type AppDispatch = typeof store.dispatch
export type AppStore = typeof store