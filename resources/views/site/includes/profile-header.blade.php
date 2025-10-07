<form action="{{route('edit-photo')}}" method="post" enctype="multipart/form-data">
  @csrf
  <div class="profile-pic position-relative">
    @if ($firstImage= $user->getFirstMediaUrl('photo_profile','thumb'))
    <img loading="lazy" class="w-100" src="{{$firstImage}}" alt="{{$user->name}}" id="photo">
    @else
    <img loading="lazy" class="w-100" src="{{url('site/images/profile_user_avatar_icon.webp')}}" alt="{{$user->name}}" id="photo">
    @endif 
    <div class="profile-pic-icon">
      <i class="bi bi-camera-fill"></i>
    </div>
    <input type="file" id="file" name="photo_profile" accept="image/*" />
    <button type="submit" class="save_img">
      <i class="bi bi-check-lg"></i>
    </button>
  </div>
</form>