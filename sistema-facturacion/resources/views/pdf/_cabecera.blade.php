<header>
    <table class="cab" width="100%">
        <tr>
            <td width="46"><img src="{{ public_path('img/logo-icono.png') }}" alt="Logo" style="width: 38px; height: 38px;"></td>
            <td>
                <div class="empresa">{{ config('facturacion.empresa.nombre') }}</div>
                <div class="sub">RUC {{ config('facturacion.empresa.ruc') }} · {{ config('facturacion.empresa.direccion') }}</div>
            </td>
            <td class="num sub">
                Sistema de Facturación e Inventarios<br>
                {{ now(config('facturacion.zona_horaria'))->format('d/m/Y H:i') }}
            </td>
        </tr>
    </table>
    <div class="barra"></div>
</header>
<footer>
    <table width="100%"><tr>
        <td>{{ config('facturacion.empresa.nombre') }}</td>
        <td class="num"><span class="pagina"></span></td>
    </tr></table>
</footer>
