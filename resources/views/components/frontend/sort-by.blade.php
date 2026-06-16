<form action="#" class="filter-list">
    <div class="filter-list__item">
        <select wire:model.live="sortBy" class="form-select">
            <option selected value="">{{__('pages.sort_by.title')}}</option>
            <option value="title:asc">{{__('pages.sort_by.name_az')}}</option>
            <option value="level_id:asc">{{__('pages.sort_by.level')}}</option>
            <option value="rating:desc">{{__('pages.sort_by.best_rated')}}</option>
        </select>
    </div>
</form>
