<footer id="footer" class="footer mt-5" style="border-top: 1px solid #3c3b5b">
    {{--<div class="footer__widgets effect-duotone effect-duotone--base">
        <div class="container">
            <div class="row row-gap-5">
                <div class="col-6 col-md-3">
                    <div class="footer__widget">
                        <h4 class="footer__widget-title h5 fst-normal">{{config('app.name')}}</h4>
                        <div class="footer__widget-content">
                            <ul class="list-unstyled footer__widget-list d-flex flex-column gap-3">
                                <li>
                                    <a href="">{{__('footer.platform.about_us')}}</a>
                                </li>
                                <li>
                                    <a href="">{{__('footer.platform.pricing')}}</a>
                                </li>
                                <li>
                                    <a href="">{{__('footer.platform.posts')}}</a>
                                </li>
                                <li>
                                    <a href="">{{__('footer.platform.roadmap')}}</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="footer__widget">
                        <h4 class="footer__widget-title h5 fst-normal">{{__('footer.community.title')}}</h4>
                        <div class="footer__widget-content">
                            <ul class="list-unstyled footer__widget-list d-flex flex-column gap-3">
                                <li>
                                    <a href="">{{__('footer.community.ranking')}}</a>
                                </li>
                                <li>
                                    <a href="">{{__('footer.community.hall_fame')}}</a>
                                </li>
                                <li>
                                    <a href="">{{__('footer.community.quests')}}</a>
                                </li>
                                <li>
                                    <a href="">{{__('footer.community.stats')}}</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="footer__widget">
                        <h4 class="footer__widget-title h5 fst-normal">{{__('footer.sections.title')}}</h4>
                        <div class="footer__widget-content">
                            <ul class="list-unstyled footer__widget-list d-flex flex-column gap-3">
                                <li>
                                    <a href="">{{__('footer.sections.modules')}}</a>
                                </li>
                                <li>
                                    <a href="">{{__('footer.sections.courses')}}</a>
                                </li>
                                <li>
                                    <a href="">{{__('footer.sections.laboratories')}}</a>
                                </li>
                                <li>
                                    <a href="">{{__('footer.sections.roadmap')}}</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="footer__widget">
                        <h4 class="footer__widget-title h5 fst-normal">{{__('footer.support.title')}}</h4>
                        <div class="footer__widget-content">
                            <ul class="list-unstyled footer__widget-list d-flex flex-column gap-3">
                                <li>
                                    <a href="">{{__('footer.support.help_center')}}</a>
                                </li>
                                <li>
                                    <a href="">{{__('footer.support.faq')}}</a>
                                </li>
                                <li>
                                    <a href="">{{__('footer.support.contact')}}</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="effect-duotone__layer">
            <div class="effect-duotone__layer-inner"></div>
        </div>
        <div class="effect-duotone__overlay"></div>
    </div>--}}

    <div class="footer__copyright">
        <div class="container">
            <div class="d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2">
                <div>Copyright © 2023 {{config('app.name')}}</div>
                <nav>
                    <ul class="footer__copyright-nav list-unstyled p-0 m-0 d-flex">
                        <li><a href="{{ route('privacy') }}">{{__('footer.privacy')}}</a></li>
                        <li><a href="{{ route('legal') }}">{{__('footer.legal')}}</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</footer>
