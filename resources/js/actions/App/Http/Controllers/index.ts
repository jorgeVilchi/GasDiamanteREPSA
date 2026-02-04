import UtilityController from './UtilityController'
import ProviderController from './ProviderController'
import IncomeController from './IncomeController'
import ExpenseController from './ExpenseController'


const Controllers = {
    UtilityController: Object.assign(UtilityController, UtilityController),
    ProviderController: Object.assign(ProviderController, ProviderController),
    IncomeController: Object.assign(IncomeController, IncomeController),
    ExpenseController: Object.assign(ExpenseController, ExpenseController),
}

export default Controllers