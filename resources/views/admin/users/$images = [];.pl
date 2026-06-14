$images = [];

if ($request->hasFile('images')) {

    foreach ($request->file('images') as $file) {

        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

        $file->move(
            public_path('uploads/items'),
            $filename
        );

        $images[] = $filename;
    }
}


                if ($request->hasFile('images')) {
            if ($item->images && File::exists(public_path($item->images))) {
                File::delete(public_path($item->images));
            }
            $file = $request->file('images');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/items/'), $filename);
            $data['images'] = 'uploads/items/'.$filename;
        }


        @php
    $image = is_array($item->images)
        ? ($item->images[0] ?? null)
        : $item->images;
@endphp

@if($image)
    <img src="{{ asset('public/uploads/items/' . $image) }}"
         alt="{{ $item->name }}"
         class="w-12 h-12 object-cover rounded-lg border">
@else
    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center text-2xl">
        📦
    </div>
@endif

@php
    $image = is_array($item->images)
        ? ($item->images[0] ?? null)
        : $item->images;
@endphp

@if($image)
    <img src="{{ asset('public/uploads/items/' . basename($image)) }}"
         class="w-10 h-10 object-cover rounded-lg">
@else
    <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
        <i class="fas fa-box text-gray-400"></i>
    </div>
@endif

@php
    $image = $user->avatar;
@endphp

@if($image)
    <img src="{{ asset('public/uploads/' . $image) }}"
         alt="{{ $user->name }}"
         class="w-20 h-20 rounded-full object-cover border-4 border-white shadow-lg">
@else
    <div class="w-20 h-20 rounded-full bg-gray-100 flex items-center justify-center text-2xl">
        👤
    </div>
@endif


<img src="{{ $transaction->fromUser->avatar 
    ? asset('public/uploads/' . $transaction->fromUser->avatar) 
    : asset('images/default-avatar.png') }}"
    class="w-8 h-8 rounded-full">