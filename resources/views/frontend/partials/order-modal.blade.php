<div x-data="{ open: false }">
    <button @click="open = true" class="px-6 py-3 text-white bg-black rounded">
        اطلب الآن
    </button>

    <div x-show="open" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50">
        <div class="w-full max-w-md p-6 bg-white rounded">
            <h2 class="mb-4 text-lg font-bold">طلب المنتج</h2>

            <form method="POST" action="{{ route('order.store') }}">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                <input name="customer_name" placeholder="الاسم" class="w-full p-2 mb-3 border" required>

                <input name="customer_phone" placeholder="رقم الهاتف" class="w-full p-2 mb-3 border" required>

                <textarea name="customer_note" placeholder="ملاحظات (اختياري)"
                    class="w-full p-2 mb-3 border"></textarea>

                <div class="flex justify-end gap-2">
                    <button type="button" @click="open = false">
                        إلغاء
                    </button>
                    <button class="px-4 py-2 text-white bg-black rounded">
                        إرسال الطلب
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>