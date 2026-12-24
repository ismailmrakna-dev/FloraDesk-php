<?php

declare(strict_types=1);
require_once "config.php";
require "categorieData.php";
require "plantsData.php";

?>

<?php
require  __DIR__ . "/includes/header.php";
?>


<!-- Add plant form -->
            <section id="add-plant"
                class="rounded-2xl border border-slate-200/80 bg-white shadow-sm shadow-slate-900/[0.02]">

                <div class="border-b border-slate-100 p-5 sm:px-6">
                    <h2 id="head-form" class="font-['Manrope'] text-xl font-bold text-slate-900">
                        Add a new plant
                    </h2>
                    <p class="mt-1 text-sm text-slate-400">
                        Enter the plant details to add it to your inventory.
                    </p>
                </div>

                <form class="space-y-5 p-5 sm:p-6">

                    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">

                        <!-- Plant name -->
                        <div>
                            <p class="error-message"></p>
                            <label for="plant-name" class="mb-2 block text-sm font-semibold text-slate-700">
                                Plant name <span class="text-rose-500">*</span>
                            </label>
                            <input id="plant-name" name="plantName" type="text" placeholder="e.g. Monstera Deliciosa"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10">
                        </div>

                        <!-- Scientific name -->
                        <div>
                            <p class="error-message"></p>
                            <label for="scientific-name" class="mb-2 block text-sm font-semibold text-slate-700">
                                Scientific name
                            </label>
                            <input id="scientific-name" name="scientificName" type="text"
                                placeholder="e.g. Monstera deliciosa"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10">
                        </div>
                        <!-- image-->
                        <div>
                            <p class="error-message"></p>
                            <label for="img-plant" class="mb-2 block text-sm font-semibold text-slate-700">
                                Image URL
                            </label>
                            <input id="img-plant" name="plantImg" type="text"
                                placeholder="e.g. https://example.com/image.jpg"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10">
                        </div>

                        <!-- Category -->
                        <div>
                            <p class="error-message"></p>
                            <label for="plant-category" class="mb-2 block text-sm font-semibold text-slate-700">
                                Category <span class="text-rose-500">*</span>
                            </label>
                            <select id="plant-category" name="category"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-600 outline-none transition focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10">
                                <option value="">Select category</option>
                                <option value="indoor">Indoor</option>
                                <option value="outdoor">Outdoor</option>
                                <option value="Aromatique">Aromatique</option>
                                <option value="flower">Flower</option>
                            </select>
                        </div>

                        <!-- Exposure -->
                        <div>
                            <p class="error-message"></p>
                            <label for="plant-exposure" class="mb-2 block text-sm font-semibold text-slate-700">
                                Sun exposure <span class="text-rose-500">*</span>
                            </label>
                            <select id="plant-exposure" name="exposure"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-600 outline-none transition focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10">
                                <option value="">Select exposure</option>
                                <option value="succulente">Succulente</option>
                                <option value="Mi-ombre">Mi-ombre</option>
                                <option value="indirect-light">Indirect light</option>
                                <option value="shade">Shade</option>
                            </select>
                        </div>

                        <!-- Quantity -->
                        <div>
                            <p class="error-message"></p>
                            <label for="plant-quantity" class="mb-2 block text-sm font-semibold text-slate-700">
                                Quantity <span class="text-rose-500">*</span>
                            </label>
                            <input id="plant-quantity" name="quantity" type="number" min="0" placeholder="e.g. 25"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10">

                        </div>

                        <!-- Price -->
                        <div>
                            <p class="error-message"></p>
                            <label for="plant-price" class="mb-2 block text-sm font-semibold text-slate-700">
                                Unit price (DH) <span class="text-rose-500">*</span>
                            </label>
                            <input id="plant-price" name="unitPrice" type="number" min="0" step="0.01"
                                placeholder="e.g. 45.00"
                                class="w-full bg-white px-4 py-3 text-sm outline-none placeholder:text-slate-400">
                            <span
                                class="flex items-center border-l border-slate-200 bg-slate-50 px-4 text-sm font-medium text-slate-500">
                                DH
                            </span>
                        </div>
                    </div>

                    <!-- Form actions -->
                    <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-100 pt-5 sm:flex-row">
                        <button type="reset"
                            class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                            Reset form
                        </button>

                        <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-800">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 5v14M5 12h14" />
                            </svg>
                            Save plant
                        </button>
                    </div>
                </form>
            </section>

<?php
require  __DIR__ . "/includes/footer.php";
?>            