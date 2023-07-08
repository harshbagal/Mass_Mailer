<x-app-layout>
    @if (Session::has('success'))
        <script>
            Swal.fire(
                'Good job!',
                '{{ Session::get('success') }}',
                'success'
            )
        </script>
    @endif
    <div class="main-content">
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="card">
                    <div class="card-statistic-4">
                        <div class="align-items-center justify-content-between">
                            <div class="row ">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pr-3 pt-3 pb-3">
                                    <div class="card-content" style="display: flex;">
                                        <form action="/send-emails" method="post" class="col-lg-3">
                                            @csrf
                                            <label for="design_name">Select Design Name</label>
                                            <select name="design_name" class="form-select">
                                                @foreach ($design->getCategoriesDropdown() as $value => $label)
                                                    <option value="{{ $value }}">{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="btn btn-primary mt-3">Send Mail</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
