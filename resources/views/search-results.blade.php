@foreach ($results as $result)
  <div class="p-8 bg-white rounded-md  pb-4">
    <h3>{{ $result->name }}</h3>
    <p class="text-gray-600 text-sm">{{  $result->email }}</p>
  </div>
@endforeach

<div class="flex content-start px-5 mt-5">
  {{  $results->links('search-pagination') }}
</div>
