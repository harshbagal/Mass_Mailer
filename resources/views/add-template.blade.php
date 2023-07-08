<x-app-layout>
    @if (Session::has('created'))
        <script>
            Swal.fire(
                'Good job!',
                '{{ Session::get('created') }}',
                'success'
            )
        </script>
    @endif
    <div class="main-content" style="min-height: 662px;">
        <section class="section">
            <div class="section-body">
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                        <div class="card">
                            <div class="boxs mail_listing">
                                <div class="inbox-center table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th colspan="1">
                                                    <div class="inbox-header">
                                                        Compose New Message
                                                    </div>
                                                </th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <form class="composeForm" action="{{ 'create-template' }}" method="POST">
                                            @csrf
                                            <div class="row">
                                                <div class="col-lg-6 form-group">
                                                    <div class="form-line">
                                                        <input type="text" id="email_address" class="form-control"
                                                            name="design_name" placeholder="Design Name">
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 form-group">
                                                    <div class="form-line">
                                                        <input type="text" id="subject" class="form-control"
                                                            name="creater" value="{{ Auth::user()->name }}" readonly>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-lg-12 form-group">
                                                    <div class="form-line">
                                                        <input type="text" id="email_address" class="form-control" id="subject"
                                                            name="subject" placeholder="Subject">
                                                    </div>
                                                </div>
                                            </div>

                                            <textarea id="ckeditor" style="visibility: hidden;" name="design"></textarea>
                                            <div class="m-l-0 m-t-20 m-b-20">
                                                <button type="submit"
                                                    class="btn btn-info btn-border-radius waves-effect">
                                                    <i class="fa-solid fa-plus"></i>
                                                    Create Design
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
