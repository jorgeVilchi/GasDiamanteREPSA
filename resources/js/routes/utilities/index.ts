import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
/**
* @see \App\Http\Controllers\UtilityController::index
* @see app/Http/Controllers/UtilityController.php:9
* @route '/utilities'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/utilities',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\UtilityController::index
* @see app/Http/Controllers/UtilityController.php:9
* @route '/utilities'
*/
index.url = (options?: RouteQueryOptions) => {




    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\UtilityController::index
* @see app/Http/Controllers/UtilityController.php:9
* @route '/utilities'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\UtilityController::index
* @see app/Http/Controllers/UtilityController.php:9
* @route '/utilities'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\UtilityController::index
* @see app/Http/Controllers/UtilityController.php:9
* @route '/utilities'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\UtilityController::index
* @see app/Http/Controllers/UtilityController.php:9
* @route '/utilities'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\UtilityController::index
* @see app/Http/Controllers/UtilityController.php:9
* @route '/utilities'
*/
indexForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

index.form = indexForm



const utilities = {
    index: Object.assign(index, index),
}

export default utilities