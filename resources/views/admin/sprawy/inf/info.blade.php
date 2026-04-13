<section class="w-100"> 
  @foreach ($infos as $info)
    <h5>{{ $info->sprawa->title }} > {{ $info->object->title  }}</h5>
    <a class="btn btn-warning" href="{{ route('info.edit', $info) }}">Изменить</a>
    <div class="d-flex justify-content-between" >
      <div class="w-50">
        <table class="table table-bordered">
            <thead>
              <tr>
                <th scope="col">#</th>
                <th scope="col">
                  @switch($info->table_type)
                    @case(0)
                      Муж. род
                      @break
                    @case(1)
                      1 лицо
                      @break
                  @endswitch                  
                </th>
                <th scope="col">
                  @switch($info->table_type)
                    @case(0)
                      Жен. род
                      @break
                    @case(1)
                      2 лицо
                      @break
                  @endswitch                  
                </th>
                <th scope="col">
                  @switch($info->table_type)
                    @case(0)
                      Ср. род
                      @break
                    @case(1)
                      3 лицо
                      @break
                  @endswitch 
                </th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <th scope="row">Ед. число</th>
                <td>{{ $info->table1 }}</td>
                <td>{{ $info->table2 }}</td>
                <td>{{ $info->table3 }}</td>
              </tr>
              <tr>
                <th scope="row">Мн. число</th>
                <td>{{ $info->table4 }}</td>
                <td>{{ $info->table5 }}</td>
                <td>{{ $info->table6 }}</td>
              </tr>
            </tbody>
          </table>
      </div>    
      <div class="w-50">
        <h5>Примечание</h5>
        <div class="alert alert-primary" role="alert">
          {{ $info->note }}
        </div>
        <h5>Примеры</h5>
        <div class="alert alert-warning" role="alert"> 
          {{ $info->example }}    
        </div>
        <h5>Важная информация</h5>
        <div class="alert alert-danger" role="alert">
          {{ $info->important }}       
        </div>
      </div>
    </div>
  @endforeach
</section>