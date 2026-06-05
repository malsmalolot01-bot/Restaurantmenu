<!DOCTYPE html>
<html>
<head>
    <title>Edit Menu</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <h1>Edit Menu Item</h1>

    @if ($errors->any())
        <div style="border: 1px solid red; padding: 10px; background-color: #ffebee; margin-bottom: 20px;">
            <h4 style="color: red; margin-top: 0;">Validation Errors:</h4>
            <ul style="color: red;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('menus.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div style="margin-bottom: 15px;">
            <label for="menu_code">Menu Code:</label><br>
            <input type="text" name="menu_code" id="menu_code" required style="padding: 8px; width: 300px;" value="{{ $menu->menu_code }}">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="food_name">Food Name:</label><br>
            <input type="text" name="food_name" id="food_name" required style="padding: 8px; width: 300px;" value="{{ $menu->food_name }}">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="category">Category:</label><br>
            <input type="text" name="category" id="category" required style="padding: 8px; width: 300px;" value="{{ $menu->category }}">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="price">Price:</label><br>
            <input type="number" name="price" id="price" step="0.01" required style="padding: 8px; width: 300px;" value="{{ $menu->price }}">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="food_image">Food Image:</label><br>
            @if ($menu->food_image)
                <div style="margin-bottom: 10px;">
                    <img src="{{ asset('uploads/menu_images/' . $menu->food_image) }}" alt="Current Image" style="width: 100px; height: 100px;">
                    <p>Current image</p>
                </div>
            @endif
            <input type="file" name="food_image" id="food_image" accept="image/*" style="padding: 8px; width: 300px;">
        </div>

        <div>
            <button type="submit">
                <i class="fas fa-save"></i> Update
            </button>
            <a href="{{ route('menus.index') }}">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </form>
</body>
</html>
