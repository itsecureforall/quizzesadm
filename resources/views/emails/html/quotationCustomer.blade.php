<style type="text/css">

    .rize ul {
        margin: 0;
        padding: 0;
    }

    .rize li {
        display: inline-block;
        text-decoration: unset;
    }

    .rize a {
        text-decoration: none;
    }

    .rize h5 {
        margin: 10px;
        color: #777;
    }

    .rize .text-center {
        text-align: center
    }

    .rize .header .header-logo a {
        display: block;
        margin: 0;
        padding: 25px 0 20px;
        text-align: center;
    }

    .rize .review-name h5 {
        margin: 0;
        color: #232323;
        font-size: 18px;
        text-align: center;
        text-transform: capitalize;
        font-weight: 500;
    }

</style>



<div class="rize" style="margin: 20px auto;text-align: center; margin: 0 auto; width: 650px; font-family: 'Rubik', sans-serif; background-color: #e2e2e2; display: block;">
    <table align="center" border="0" cellpadding="0" cellspacing="0"
           style="background-color: white; width: 100%; padding: 0 30px; box-shadow: 0px 0px 14px -4px rgba(0, 0, 0, 0.2705882353);  -webkit-box-shadow: 0px 0px 14px -4px rgba(0, 0, 0, 0.2705882353);">
        <tbody>
        <tr>
            <td>
                <table align="center" border="0" cellpadding="0" cellspacing="0" width="100%">
                    <tr class="header" style="display: block;">
                        <td class="header-logo" style="text-align: center; display: block;" align="top">
                            <a href="{{route('web.home')}}">
                                <img src="{{asset('images/logo-rizesolutions.png')}}" alt="{{env('APP_NAME')}}" style="width: 50%;" class="main-logo">
                            </a>
                        </td>

                        <td class="review-name" style="margin-bottom: 20px; display: block;">
                            <h5>Bonjour {{$customer_name}},</h5>
                        </td>

                        <td style="margin-bottom: 20px; display: block;">
                            <p>Merci de l'intérêt que vous portez à {{env('APP_NAME')}}.</p>
                            <p style="margin-bottom: 50px">Votre demande a bien été prise en compte. Nous vous recontacterons dans un délai de 48h maximum. A très vite.</p>
                            <p>Cordialement,</p>
                            <p>L'équipe {{env('APP_NAME')}}</p>
                        </td>

                    </tr>
                </table>
            </td>
        </tr>
        </tbody>
    </table>

    <table class="text-center" align="center" border="0" cellpadding="0" cellspacing="0" width="100%"
           style="background-color: #050635; color: white; padding: 40px 30px;">
        <tr>
            <td>
                <table border="0" cellpadding="0" cellspacing="0" width="100%">
                    <tr>
                        <td>
                            <h5 style="font-size: 13px; margin: 0; color:#ddd; letter-spacing:1px; font-weight: 500;">
                                {{env('APP_NAME')}}, All rights reserved., For more information, please visit our website. {{env('APP_URL')}}
                            </h5>
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 100%">
                            <table class="contact-table" style="width: 100%; margin-top: 10px;">
                                <tbody style="display: block; width: 100%;">
                                <tr
                                    style="display: block; width: 100%;display: flex; align-items: center; justify-content: center;">
                                    <td>
                                        <a href="javascript:void(0)"
                                           style="color: #ffffff; font-weight: 500; text-decoration: underline;">Se désabonner</a>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</div>
